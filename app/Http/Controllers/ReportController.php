<?php

namespace App\Http\Controllers;

use App\Models\AssetUnit;
use App\Models\ConditionHistory;
use App\Models\Distribution;
use App\Models\IncomingItem;
use App\Models\Item;
use App\Models\Loan;
use App\Models\Location;
use App\Models\OutgoingItem;
use App\Models\Submission;
use App\Support\AssetCondition;
use App\Support\Departments;
use App\Support\ExcelSanitizer;
use App\Support\KibReportSchema;
use App\Support\ReportTypes;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;

class ReportController extends Controller
{
    /**
     * Ukuran halaman yang diizinkan untuk tabel laporan.
     */
    private const PER_PAGE_OPTIONS = [10, 25, 50];

    /**
     * Halaman laporan inventaris dan transaksi logistik dengan filter.
     */
    public function index(Request $request): View
    {
        $type = $this->resolveType($request);
        $this->authorizeReportType($request, $type);

        $filters = $this->filters($request, $type);
        $perPage = $this->resolvePerPage($request);

        $isPrint = $request->get('export') === 'print';
        $query = $this->buildQuery($type, $filters);

        $data = $isPrint ? $query->get() : $query->paginate($perPage)->withQueryString();

        $summary = $this->summary($type, $filters);
        $filterSummary = $this->filterSummary($filters, $summary, $type);

        $kibKey = $type === 'kib' ? $filters['kib'] : null;
        $reportTitle = $kibKey ? KibReportSchema::officialTitle($kibKey) : ReportTypes::title($type);

        $viewData = [
            'data' => $data,
            'type' => $type,
            'reportTitle' => $reportTitle,
            'filters' => $filters,
            'showDisposed' => $filters['unit_status'] === 'disposed',
            'startDate' => $filters['start_date'],
            'endDate' => $filters['end_date'],
            'department' => $filters['department'],
            'departmentLabel' => Departments::label($filters['department']),
            'summary' => $summary,
            'filterSummary' => $filterSummary,
            'perPage' => $perPage,
            'perPageOptions' => self::PER_PAGE_OPTIONS,
            'locations' => $type === 'kib' ? collect() : Location::orderBy('name')->get(['id', 'name', 'code']),
            'datePresets' => $this->datePresets($filters),
            'kibKey' => $kibKey,
            'kibYears' => $kibKey ? KibReportSchema::availableYears($kibKey) : collect(),
        ];

        if ($isPrint) {
            return view('reports.print', $viewData);
        }

        return view('reports.index', $viewData);
    }

    /**
     * Unduh laporan dalam bentuk PDF (server-side render via dompdf).
     */
    public function exportPdf(Request $request): Response
    {
        $validated = $this->validatedType($request);

        $type = $validated['type'];
        $this->authorizeReportType($request, $type);

        $filters = $this->filters($request, $type);
        $data = $this->buildQuery($type, $filters)->get();
        $summary = $this->summary($type, $filters);

        $kibKey = $type === 'kib' ? $filters['kib'] : null;
        $reportTitle = $kibKey ? KibReportSchema::officialTitle($kibKey) : ReportTypes::title($type);
        $slug = $kibKey ? 'kib-'.$kibKey : $type;

        $fileName = 'laporan-'.$slug.'-'.date('Y-m-d-His').'.pdf';
        $pdf = Pdf::loadView('reports.pdf', [
            'data' => $data,
            'type' => $type,
            'kibKey' => $kibKey,
            'filters' => $filters,
            'reportTitle' => $reportTitle,
            'department' => $filters['department'],
            'departmentLabel' => Departments::label($filters['department']),
            'startDate' => $filters['start_date'],
            'endDate' => $filters['end_date'],
            'summary' => $summary,
            'showDisposed' => $filters['unit_status'] === 'disposed',
            'filterSummary' => $this->filterSummary($filters, $summary, $type),
        ])->setPaper('a4', 'landscape');

        return $pdf->download($fileName);
    }

    /**
     * Unduh laporan dalam bentuk Excel (.xlsx) via PhpSpreadsheet.
     */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        $validated = $this->validatedType($request);

        $type = $validated['type'];
        $this->authorizeReportType($request, $type);

        $filters = $this->filters($request, $type);
        $data = $this->buildQuery($type, $filters)->get();

        if ($type === 'kib') {
            return $this->exportKibExcel($filters['kib'], $data, $filters);
        }

        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle(substr(str_replace(['-', ' '], '_', ucfirst($type)), 0, 31));

        $columns = $this->excelColumns($type);
        $rows = [];

        foreach ($data as $record) {
            if ($type === 'kib') {
                $kib = $filters['kib'] ?? KibReportSchema::DEFAULT_KIB;
                $base = $this->buildQuery('kib', $filters);

                return [
                    'transactions' => (clone $base)->count(),
                    'total_value' => (int) (clone $base)->sum(KibReportSchema::totalField($kib)),
                    'total_label' => KibReportSchema::totalLabel($kib),
                ];
            }

            if ($type === 'inventory') {
                foreach ($this->inventoryRows($record, $filters) as $row) {
                    $rows[] = $this->excelRow('inventory', $row);
                }

                continue;
            }

            $rows[] = $this->excelRow($type, $record);
        }

        $lastColumn = Coordinate::stringFromColumnIndex(count($columns));

        foreach ($columns as $index => $label) {
            ExcelSanitizer::setCellSafe($sheet, Coordinate::stringFromColumnIndex($index + 1).'1', $label);
        }

        $headerStyle = $sheet->getStyle('A1:'.$lastColumn.'1');
        $headerStyle->getFont()->setBold(true);
        $headerStyle->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFE8EFF7');
        $headerStyle->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        foreach ($rows as $rowIndex => $row) {
            $excelRow = $rowIndex + 2;
            foreach ($row as $colIndex => $value) {
                ExcelSanitizer::setCellSafe($sheet, Coordinate::stringFromColumnIndex($colIndex + 1).$excelRow, $value);
            }
        }

        foreach (range(1, count($columns)) as $colIndex) {
            $columnLetter = Coordinate::stringFromColumnIndex($colIndex);
            $sheet->getColumnDimension($columnLetter)->setAutoSize(true);
        }

        $sheet->getStyle('A1:'.$lastColumn.($rows ? count($rows) + 1 : 1))
            ->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

        $tempPath = tempnam(sys_get_temp_dir(), 'laporan').'.xlsx';
        $writer = new Xlsx($spreadsheet);
        $writer->save($tempPath);

        $fileName = 'laporan-'.$type.'-'.date('Y-m-d-His').'.xlsx';

        return response()->download($tempPath, $fileName)->deleteFileAfterSend(true);
    }

    /**
     * Validasi tipe laporan dan rentang tanggal (dipakai export PDF & Excel).
     */
    private function validatedType(Request $request): array
    {
        return $request->validate([
            'type' => ['required', 'in:inventory,incoming,outgoing,distribution,submission,loan,condition,kib'],
            'kib' => ['nullable', 'in:kib_a,kib_b,kib_c,kib_d,kib_e,kib_f,non_inventaris'],
            'tahun' => ['nullable', 'integer', 'min:1901', 'max:2155'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date'],
        ]);
    }

    private function authorizeReportType(Request $request, string $type): void
    {
        if ($type === 'kib' && ! $request->user()->isSarpras()) {
            abort(403, 'Akses ditolak: Laporan KIB hanya dapat diakses oleh Sarpras.');
        }
    }

    /**
     * Jenis laporan yang dipilih; fallback ke inventaris bila tidak valid.
     */
    private function resolveType(Request $request): string
    {
        $type = (string) $request->get('type', 'inventory');

        return ReportTypes::isKnown($type) ? $type : 'inventory';
    }

    private function resolvePerPage(Request $request): int
    {
        $perPage = (int) $request->get('per_page', 25);

        return in_array($perPage, self::PER_PAGE_OPTIONS, true) ? $perPage : 25;
    }

    /**
     * Kajur otomatis dikunci ke jurusannya; role lain bebas memilih filter.
     * Nilai jurusan dinormalkan ke kode kanonik (config/departments.php).
     */
    private function resolveDepartment(Request $request): ?string
    {
        $user = $request->user();
        $department = Departments::normalize($request->get('department'));

        if ($user->isKajur()) {
            if (empty($user->department)) {
                abort(403, 'Akses ditolak: Jurusan akun Kajur belum diatur.');
            }
            $department = $user->department;
        }

        return $department;
    }

    /**
     * Seluruh filter aktif yang dipakai query laporan.
     *
     * @return array<string,mixed>
     */
    private function filters(Request $request, string $type = 'inventory'): array
    {
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        return [
            'department' => $this->resolveDepartment($request),
            'start_date' => $startDate ?: null,
            'end_date' => $endDate ?: null,
            'location_id' => $request->filled('location_id') ? (int) $request->get('location_id') : null,
            'condition' => AssetCondition::isValid($request->get('condition'))
                ? $request->get('condition')
                : null,
            'unit_status' => in_array($request->get('unit_status'), array_keys(AssetUnit::STATUS_LABELS), true)
                ? $request->get('unit_status')
                : null,
            'status' => in_array($request->get('status'), array_merge(
                ['draft', 'submitted', 'reviewed_sarpras', 'approved', 'rejected', 'cancelled'],
                array_keys(Loan::STATUS_META),
            ), true)
                ? $request->get('status')
                : null,
            'item' => $request->filled('item') ? trim((string) $request->get('item')) : null,
            'kib' => $type === 'kib' ? KibReportSchema::resolve($request->get('kib')) : null,
            'tahun' => $request->filled('tahun') ? (int) $request->get('tahun') : null,
            'jenis_aset' => $request->filled('jenis_aset') ? (string) $request->get('jenis_aset') : null,
        ];
    }

    /**
     * Bangun query laporan sesuai jenis dan filter.
     */
    private function buildQuery(string $type, array $filters): Builder
    {
        $startDate = $filters['start_date'];
        $endDate = $filters['end_date'];
        $department = $filters['department'];

        switch ($type) {
            case 'incoming':
                $query = IncomingItem::with(['item', 'user'])->latest('entry_date');
                $this->applyDateRange($query, 'entry_date', $startDate, $endDate);
                if ($department) {
                    $query->whereHas('item', fn ($q) => $q->where('department', $department));
                }
                break;

            case 'outgoing':
                $query = OutgoingItem::with(['item', 'user'])->latest('exit_date');
                $this->applyDateRange($query, 'exit_date', $startDate, $endDate);
                if ($department) {
                    $query->whereHas('item', fn ($q) => $q->where('department', $department));
                }
                break;

            case 'distribution':
                $query = Distribution::with(['item', 'toLocation', 'user'])->latest('distribution_date');
                $this->applyDateRange($query, 'distribution_date', $startDate, $endDate);
                if ($department) {
                    $query->where('recipient_department', $department);
                }
                break;

            case 'submission':
                $query = Submission::with(['user', 'items'])->latest();
                $this->applyDateRange($query, 'created_at', $startDate, $endDate, true);
                if ($department) {
                    $query->where('department', $department);
                }
                if ($filters['status']) {
                    $query->where('status', $filters['status']);
                }
                break;

            case 'loan':
                $query = Loan::with(['item', 'assetUnit', 'borrower', 'recordedBy'])
                    ->orderByDesc('loan_date')
                    ->orderByDesc('id');
                $this->applyDateRange($query, 'loan_date', $startDate, $endDate);
                if ($department) {
                    $query->where('borrower_department', $department);
                }
                if ($filters['status']) {
                    // "Terlambat" dihitung efektif: mencakup baris berstatus
                    // dipinjam yang sudah melewati tenggat.
                    $filters['status'] === 'terlambat'
                        ? $query->overdue()
                        : $query->where('status', $filters['status']);
                }
                if ($filters['item']) {
                    $search = $filters['item'];
                    $query->where(function ($q) use ($search) {
                        $q->whereHas('item', fn ($i) => $i
                            ->where('name', 'like', "%{$search}%")
                            ->orWhere('code', 'like', "%{$search}%"))
                            ->orWhereHas('assetUnit', fn ($u) => $u
                                ->where('unit_inventory_number', 'like', "%{$search}%")
                                ->orWhere('serial_number', 'like', "%{$search}%"));
                    });
                }
                break;

            case 'kib':
                $query = KibReportSchema::query(
                    $filters['kib'] ?? KibReportSchema::DEFAULT_KIB,
                    $filters['tahun'] ?? null,
                    $filters['item'] ?? null,
                    $filters['jenis_aset'] ?? null,
                );
                break;

            case 'condition':
                $query = ConditionHistory::with(['item', 'assetUnit', 'user'])
                    ->latest('recorded_at')
                    ->latest('id');
                $this->applyDateRange($query, 'recorded_at', $startDate, $endDate, true);
                if ($department) {
                    $query->whereHas('item', fn ($q) => $q->where('department', $department));
                }
                if ($filters['condition']) {
                    $query->where('to_condition', $filters['condition']);
                }
                break;

            case 'inventory':
            default:
                $query = Item::with(['location', 'assetUnits.location'])->orderBy('code')->orderBy('id');
                if ($department) {
                    $query->where('department', $department);
                }
                if ($startDate || $endDate) {
                    $this->applyDateRange($query, 'created_at', $startDate, $endDate, true);
                }
                if ($filters['location_id']) {
                    $locationId = $filters['location_id'];
                    $query->where(fn ($q) => $q
                        ->where('location_id', $locationId)
                        ->orWhereHas('assetUnits', fn ($u) => $u->where('location_id', $locationId)));
                }
                if ($filters['condition']) {
                    $condition = $filters['condition'];
                    $query->where(fn ($q) => $q
                        ->where('current_condition', $condition)
                        ->orWhereHas('assetUnits', fn ($u) => $u->where('current_condition', $condition)));
                }
                if ($filters['unit_status']) {
                    $status = $filters['unit_status'];
                    $query->where(fn ($q) => $q
                        ->where('current_status', $status)
                        ->orWhereHas('assetUnits', fn ($u) => $u->where('current_status', $status)));
                }
                break;
        }

        return $query;
    }

    private function applyDateRange(Builder $query, string $column, ?string $startDate, ?string $endDate, bool $withTime = false): void
    {
        if (! $startDate && ! $endDate) {
            return;
        }

        $start = $startDate ? ($withTime ? $startDate.' 00:00:00' : $startDate) : null;
        $end = $endDate ? ($withTime ? $endDate.' 23:59:59' : $endDate) : null;

        if ($start && $end) {
            $query->whereBetween($column, [$start, $end]);
        } elseif ($start) {
            $query->where($column, '>=', $start);
        } else {
            $query->where($column, '<=', $end);
        }
    }

    /**
     * Kartu ringkasan melalui query agregat (bukan iterasi baris data).
     *
     * @return array<string,mixed>
     */
    private function summary(string $type, array $filters): array
    {
        if ($type === 'kib') {
            $kib = $filters['kib'] ?? KibReportSchema::DEFAULT_KIB;
            $base = $this->buildQuery('kib', $filters);

            return [
                'transactions' => (clone $base)->count(),
                'total_value' => (int) (clone $base)->sum(KibReportSchema::totalField($kib)),
                'total_label' => KibReportSchema::totalLabel($kib),
            ];
        }

        if ($type === 'inventory') {
            return $this->inventorySummary($filters);
        }

        if ($type === 'loan') {
            return $this->loanSummary($filters);
        }

        if ($type === 'condition') {
            return $this->conditionSummary($filters);
        }

        $base = $this->buildQuery($type, $filters);

        if ($type === 'submission') {
            $rows = (clone $base)->withSum('items as items_quantity', 'quantity')->get();

            return [
                'transactions' => $rows->count(),
                'quantity' => (int) $rows->sum('items_quantity'),
            ];
        }

        return [
            'transactions' => (clone $base)->count(),
            'quantity' => (int) (clone $base)->sum('quantity'),
        ];
    }

    /**
     * Agregat peminjaman: jumlah per status dan jumlah baris terlambat.
     * Hari terlambat dihitung dengan Carbon (bukan fungsi SQL) agar hasil
     * sama di SQLite, MySQL, dan MariaDB.
     *
     * @return array<string,mixed>
     */
    private function loanSummary(array $filters): array
    {
        $rows = $this->buildQuery('loan', $filters)->get();
        $statuses = array_fill_keys(array_keys(Loan::STATUS_META), 0);
        $overdue = 0;

        foreach ($rows as $loan) {
            // Status efektif: pinjaman `dipinjam` yang lewat tenggat dihitung
            // sebagai `terlambat` tanpa mengubah data tersimpan.
            $effective = $loan->effective_status;
            $statuses[$effective] = ($statuses[$effective] ?? 0) + 1;
            if ($loan->lateDays() > 0) {
                $overdue++;
            }
        }

        return [
            'transactions' => $rows->count(),
            'quantity' => (int) $rows->sum('quantity'),
            'statuses' => $statuses,
            'overdue' => $overdue,
        ];
    }

    /**
     * Agregat riwayat kondisi: jumlah perubahan dan jumlah per kondisi tujuan.
     *
     * @return array<string,mixed>
     */
    private function conditionSummary(array $filters): array
    {
        $base = $this->buildQuery('condition', $filters);
        $countsByCondition = (clone $base)
            ->reorder()
            ->selectRaw('to_condition, count(*) as total')
            ->groupBy('to_condition')
            ->pluck('total', 'to_condition');

        $conditions = array_fill_keys(AssetCondition::values(), 0);
        foreach ($countsByCondition as $condition => $total) {
            $conditions[$condition] = (int) $total;
        }

        return [
            'transactions' => (clone $base)->count(),
            'quantity' => 0,
            'conditions' => $conditions,
        ];
    }

    /**
     * Agregat inventaris per unit: total, per kondisi, per status.
     *
     * @return array<string,mixed>
     */
    private function inventorySummary(array $filters): array
    {
        $itemIds = $this->buildQuery('inventory', $filters)->pluck('id');

        if ($itemIds->isEmpty()) {
            return ['rows' => 0, 'conditions' => [], 'statuses' => []];
        }

        $unitItemIds = Item::whereIn('id', $itemIds)
            ->where('item_type', 'individual')
            ->has('assetUnits')
            ->pluck('id');
        $plainItemIds = $itemIds->diff($unitItemIds);

        $conditionCounts = [];
        $statusCounts = [];
        $rows = 0;

        if ($unitItemIds->isNotEmpty()) {
            $units = AssetUnit::whereIn('item_id', $unitItemIds)
                ->selectRaw('current_condition, current_status, count(*) as total')
                ->groupBy('current_condition', 'current_status')
                ->get();

            foreach ($units as $group) {
                $count = (int) $group->total;
                $rows += $count;
                $conditionCounts[$group->current_condition] = ($conditionCounts[$group->current_condition] ?? 0) + $count;
                $statusCounts[$group->current_status] = ($statusCounts[$group->current_status] ?? 0) + $count;
            }
        }

        if ($plainItemIds->isNotEmpty()) {
            $items = Item::whereIn('id', $plainItemIds)
                ->selectRaw('current_condition, current_status, count(*) as total')
                ->groupBy('current_condition', 'current_status')
                ->get();

            foreach ($items as $group) {
                $count = (int) $group->total;
                $rows += $count;
                $conditionCounts[$group->current_condition] = ($conditionCounts[$group->current_condition] ?? 0) + $count;
                $statusCounts[$group->current_status] = ($statusCounts[$group->current_status] ?? 0) + $count;
            }
        }

        return [
            'rows' => $rows,
            'conditions' => $conditionCounts,
            'statuses' => $statusCounts,
        ];
    }

    /**
     * Baris ringkasan filter yang ditampilkan di layar, print, dan pdf.
     *
     * @param  array<string,mixed>  $summary
     */
    private function filterSummary(array $filters, array $summary, string $type): string
    {
        if ($type === 'kib') {
            $kibLabel = KibReportSchema::label($filters['kib'] ?? KibReportSchema::DEFAULT_KIB);
            $tahun = $filters['tahun'] ? (string) $filters['tahun'] : 'semua';
            $rows = $summary['transactions'] ?? 0;

            return 'Jenis: '.$kibLabel
                .' · Tahun: '.$tahun
                .' · '.$rows.' baris'
                .' · dibuat '.now()->translatedFormat('d M Y H:i');
        }

        $period = ($filters['start_date'] && $filters['end_date'])
            ? $this->formatDate($filters['start_date']).' – '.$this->formatDate($filters['end_date'])
            : 'semua';

        $department = $filters['department']
            ? (Departments::label($filters['department']) ?? $filters['department'])
            : 'semua';

        $rows = $type === 'inventory' ? ($summary['rows'] ?? 0) : ($summary['transactions'] ?? 0);

        return 'Periode: '.$period
            .' · Jurusan: '.$department
            .' · '.$rows.' baris'
            .' · dibuat '.now()->translatedFormat('d M Y H:i');
    }

    private function formatDate(string $date): string
    {
        try {
            return Carbon::parse($date)->translatedFormat('d M Y');
        } catch (\Throwable) {
            return $date;
        }
    }

    /**
     * Preset rentang tanggal untuk membantu pengguna. Setiap preset berisi
     * label + query string yang siap dipasang ke link.
     *
     * @return array<int,array{label:string,query:array<string,string>}>
     */
    private function datePresets(array $filters): array
    {
        $today = now();

        $presets = [
            'Bulan ini' => [$today->copy()->startOfMonth(), $today->copy()->endOfMonth()],
            'Triwulan ini' => [$today->copy()->startOfQuarter(), $today->copy()->endOfQuarter()],
            '30 hari terakhir' => [$today->copy()->subDays(29), $today->copy()],
            'Tahun ini' => [$today->copy()->startOfYear(), $today->copy()->endOfYear()],
        ];

        $result = [];
        foreach ($presets as $label => [$start, $end]) {
            $result[] = [
                'label' => $label,
                'query' => array_merge(request()->query(), [
                    'start_date' => $start->format('Y-m-d'),
                    'end_date' => $end->format('Y-m-d'),
                ]),
            ];
        }

        return $result;
    }

    /**
     * Daftar label kolom untuk file Excel per jenis laporan.
     */
    private function excelColumns(string $type): array
    {
        return match ($type) {
            'incoming' => ['No. Transaksi', 'Nama Barang', 'Jumlah', 'Asal / Sumber', 'Tanggal Masuk', 'Pencatat'],
            'outgoing' => ['No. Transaksi', 'Nama Barang', 'Jumlah', 'Alasan Keluar', 'Tanggal Keluar', 'Pencatat'],
            'distribution' => ['No. Distribusi', 'Nama Barang', 'Jumlah', 'Lokasi Tujuan', 'Jurusan Penerima', 'Tanggal'],
            'submission' => ['No. Pengajuan', 'Judul', 'Jurusan', 'Pengaju', 'Status', 'Tanggal'],
            'loan' => ['No. Peminjaman', 'Barang', 'No. Unit', 'Peminjam', 'Jurusan', 'Tanggal Pinjam', 'Rencana Kembali', 'Tanggal Kembali', 'Status', 'Hari Terlambat'],
            'condition' => ['Barang', 'No. Unit', 'Dari Kondisi', 'Ke Kondisi', 'Tanggal Perubahan', 'Pencatat', 'Catatan'],
            default => ['Kode Barang', 'No. Unit', 'No. Seri', 'Nama Barang', 'Kategori', 'Jumlah/Stok', 'Kondisi', 'Status Unit', 'Lokasi', 'Jurusan'],
        };
    }

    /**
     * Baris inventaris untuk ekspor; unit berstatus 'disposed' disembunyikan
     * kecuali filter unit_status menyebut 'disposed' secara eksplisit.
     *
     * @param  array<string,mixed>  $filters
     * @return array<int,object>
     */
    private function inventoryRows(Item $item, array $filters = []): array
    {
        $asRow = function (?string $unitNo, ?string $serial, int $stock, string $condition, ?string $status, $location) use ($item) {
            return (object) [
                'code' => $item->code,
                'unit_no' => $unitNo,
                'serial_number' => $serial,
                'name' => $item->name,
                'category' => $item->category,
                'stock' => $stock,
                'unit' => $item->unit,
                'current_condition' => $condition,
                'current_status' => $status,
                'location' => $location,
                'department' => $item->department,
            ];
        };

        if ($item->isIndividual() && $item->assetUnits && $item->assetUnits->isNotEmpty()) {
            $showDisposed = ($filters['unit_status'] ?? null) === 'disposed';

            return $item->assetUnits
                ->filter(fn ($unit) => $showDisposed || $unit->current_status !== 'disposed')
                ->map(fn ($unit) => $asRow(
                    $unit->unit_inventory_number,
                    $unit->serial_number,
                    1,
                    $unit->current_condition,
                    $unit->current_status,
                    $unit->location
                ))
                ->values()
                ->all();
        }

        return [$asRow(
            $item->inventory_number,
            $item->serial_number,
            (int) $item->stock,
            $item->current_condition,
            $item->current_status,
            $item->location
        )];
    }

    /**
     * Konversi satu baris data menjadi array nilai sesuai urutan kolom Excel.
     */
    private function excelRow(string $type, $record): array
    {
        return match ($type) {
            'incoming' => [
                $record->transaction_number,
                $record->item->name ?? '-',
                (int) $record->quantity,
                ucfirst((string) $record->source).($record->source_origin ? ' ('.$record->source_origin.')' : ''),
                $record->entry_date->format('d/m/Y'),
                $record->user->name ?? '-',
            ],
            'outgoing' => [
                $record->transaction_number,
                $record->item->name ?? '-',
                (int) $record->quantity,
                $record->reason,
                $record->exit_date->format('d/m/Y'),
                $record->user->name ?? '-',
            ],
            'distribution' => [
                $record->distribution_number,
                $record->item->name ?? '-',
                (int) $record->quantity,
                $record->toLocation->name ?? '-',
                $record->recipient_department ?? '-',
                $record->distribution_date->format('d/m/Y'),
            ],
            'submission' => [
                $record->submission_number,
                $record->title,
                Departments::label($record->department) ?? $record->department,
                $record->user->name ?? '-',
                Submission::statusLabel($record->status),
                $record->created_at->format('d/m/Y'),
            ],
            'loan' => [
                $record->loan_number,
                $record->item->name ?? '-',
                $record->assetUnit->unit_inventory_number ?? ($record->item->inventory_number ?? '-'),
                $record->borrower_name,
                Departments::label($record->borrower_department) ?? ($record->borrower_department ?: '-'),
                $record->loan_date?->format('d/m/Y') ?? '-',
                $record->due_date?->format('d/m/Y') ?? '-',
                $record->return_date?->format('d/m/Y') ?? '-',
                Loan::STATUS_META[$record->status]['label'] ?? $record->status,
                $record->lateDays(),
            ],
            'condition' => [
                $record->item->name ?? '-',
                $record->assetUnit->unit_inventory_number ?? ($record->item->inventory_number ?? '-'),
                AssetCondition::label($record->from_condition) ?? '-',
                AssetCondition::label($record->to_condition) ?? '-',
                $record->recorded_at?->format('d/m/Y H:i') ?? '-',
                $record->user->name ?? '-',
                $record->notes ?? '-',
            ],
            default => [
                $record->code,
                (string) ($record->unit_no ?? ''),
                (string) ($record->serial_number ?? ''),
                $record->name,
                $record->category,
                $record->stock.' '.$record->unit,
                AssetCondition::label($record->current_condition) ?? '-',
                AssetUnit::STATUS_LABELS[$record->current_status] ?? ucfirst(str_replace('_', ' ', (string) $record->current_status)),
                $record->location->name ?? '-',
                Departments::label($record->department) ?? 'Umum',
            ],
        };
    }

    /**
     * Ekspor Excel (.xlsx) khusus per KIB sesuai struktur resmi (judul, header,
     * baris nomor kolom 1..N, data, baris Jumlah Harga, dan blok TTD).
     */
    private function exportKibExcel(string $kib, $data, array $filters): BinaryFileResponse
    {
        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle(KibReportSchema::sheetName($kib));

        $columns = KibReportSchema::columns($kib);
        $colCount = count($columns);
        $lastCol = Coordinate::stringFromColumnIndex($colCount);
        $priceColIdx = KibReportSchema::priceColumnIndex($kib);
        $numericIndexes = KibReportSchema::numericIndexes($kib);

        // Baris 1-2: Judul resmi KIB
        $sheet->mergeCells("A1:{$lastCol}1");
        ExcelSanitizer::setCellSafe($sheet, 'A1', KibReportSchema::officialTitle($kib));
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(13);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells("A2:{$lastCol}2");
        $sub = config('siils.school_name', 'SMKN 1 Sukatani').($filters['tahun'] ? ' — Tahun '.$filters['tahun'] : '');
        ExcelSanitizer::setCellSafe($sheet, 'A2', $sub);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Baris 4: Header kolom & Baris 5: Nomor kolom (1, 2, 3, ...)
        foreach ($columns as $i => $label) {
            $colLetter = Coordinate::stringFromColumnIndex($i + 1);
            ExcelSanitizer::setCellSafe($sheet, $colLetter.'4', $label);
            $sheet->setCellValue($colLetter.'5', $i + 1);
        }

        $sheet->getStyle("A4:{$lastCol}5")->applyFromArray([
            'font' => ['bold' => true],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['ARGB' => 'FFE8EFF7']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
        ]);

        // Baris 6+: Data
        $rowNum = 6;
        $totalField = KibReportSchema::totalField($kib);
        $totalValue = 0;

        foreach ($data as $idx => $record) {
            $values = KibReportSchema::rowValues($kib, $record, $idx + 1, false);
            $totalValue += (int) ($record->{$totalField} ?? 0);

            foreach ($values as $cIdx => $val) {
                $colLetter = Coordinate::stringFromColumnIndex($cIdx + 1);
                if (is_int($val) || is_float($val)) {
                    $sheet->setCellValue($colLetter.$rowNum, $val);
                    if (in_array($cIdx, $numericIndexes, true)) {
                        $sheet->getStyle($colLetter.$rowNum)->getNumberFormat()->setFormatCode('#,##0');
                    }
                } else {
                    ExcelSanitizer::setCellSafe($sheet, $colLetter.$rowNum, (string) $val);
                }
            }
            $rowNum++;
        }

        // Baris Jumlah Harga / Nilai Kontrak
        $priceColLetter = Coordinate::stringFromColumnIndex($priceColIdx + 1);
        $labelEndLetter = Coordinate::stringFromColumnIndex($priceColIdx);
        $sheet->mergeCells("A{$rowNum}:{$labelEndLetter}{$rowNum}");
        ExcelSanitizer::setCellSafe($sheet, "A{$rowNum}", KibReportSchema::totalLabel($kib));
        $sheet->setCellValue("{$priceColLetter}{$rowNum}", $totalValue);
        $sheet->getStyle("A{$rowNum}:{$lastCol}{$rowNum}")->getFont()->setBold(true);
        $sheet->getStyle("A{$rowNum}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        $sheet->getStyle("{$priceColLetter}{$rowNum}")->getNumberFormat()->setFormatCode('#,##0');

        // Border seluruh tabel (baris 4 s/d Jumlah Harga)
        $sheet->getStyle("A4:{$lastCol}{$rowNum}")->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

        // Blok Tempat/Tanggal & Tanda Tangan
        $sigStart = $rowNum + 2;
        $rightCol = Coordinate::stringFromColumnIndex(max(2, $colCount - 2));
        $city = (string) config('siils.kib_report_city', 'Sukatani');
        ExcelSanitizer::setCellSafe($sheet, "{$rightCol}{$sigStart}", $city.', '.now()->translatedFormat('d F Y'));

        $sigTitleRow = $sigStart + 1;
        ExcelSanitizer::setCellSafe($sheet, "B{$sigTitleRow}", 'Mengetahui Kepala SKPD');
        ExcelSanitizer::setCellSafe($sheet, "{$rightCol}{$sigTitleRow}", 'Pengurus Barang');

        $sigNameRow = $sigTitleRow + 4;
        ExcelSanitizer::setCellSafe($sheet, "B{$sigNameRow}", (string) config('siils.kib_kepala_skpd_nama', '........................................'));
        ExcelSanitizer::setCellSafe($sheet, "{$rightCol}{$sigNameRow}", (string) config('siils.kib_pengurus_barang_nama', '........................................'));

        $sigNipRow = $sigNameRow + 1;
        ExcelSanitizer::setCellSafe($sheet, "B{$sigNipRow}", 'NIP. '.config('siils.kib_kepala_skpd_nip', '........................................'));
        ExcelSanitizer::setCellSafe($sheet, "{$rightCol}{$sigNipRow}", 'NIP. '.config('siils.kib_pengurus_barang_nip', '........................................'));

        foreach (range(1, $colCount) as $colIndex) {
            $sheet->getColumnDimension(Coordinate::stringFromColumnIndex($colIndex))->setAutoSize(true);
        }

        $tempPath = tempnam(sys_get_temp_dir(), 'kib').'.xlsx';
        (new Xlsx($spreadsheet))->save($tempPath);

        return response()->download($tempPath, 'laporan-'.$kib.'-'.date('Y-m-d-His').'.xlsx')->deleteFileAfterSend(true);
    }
}
