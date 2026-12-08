<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $reportTitle }} - Sistem Inventaris Sekolah</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #333; margin: 16px; }
        .header { text-align: center; border-bottom: 2px solid #333; padding-bottom: 10px; margin-bottom: 16px; }
        .header h2 { margin: 0; text-transform: uppercase; font-size: 15px; }
        .header p { margin: 3px 0 0; color: #666; font-size: 10px; }
        .meta { margin-bottom: 10px; font-size: 10px; }
        .summary { margin-bottom: 10px; font-size: 10px; }
        .summary span { display: inline-block; margin-right: 12px; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #ccc; padding: 5px; text-align: left; }
        th { background-color: #f2f2f2; font-weight: bold; }
        td.num { text-align: right; }
        .signature { margin-top: 40px; display: flex; justify-content: space-between; }
        .signature .block { text-align: center; font-size: 10px; }
        .signature .block .empty { height: 60px; }
        .empty-row td { text-align: center; color: #888; padding: 18px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Sistem Informasi Inventaris dan Logistik Sekolah</h2>
        <p>{{ $reportTitle }}</p>
    </div>

    <div class="meta">
        <div><strong>Jenis Laporan:</strong> {{ $reportTitle }}</div>
        @if($type === 'kib' && !empty($filters['tahun']))
            <div><strong>Tahun:</strong> {{ $filters['tahun'] }}</div>
        @endif
        @if($departmentLabel && $type !== 'kib')
            <div><strong>Filter Jurusan:</strong> {{ $departmentLabel }}</div>
        @endif
        @if($startDate && $endDate && $type !== 'kib')
            <div><strong>Periode:</strong> {{ $startDate }} s.d. {{ $endDate }}</div>
        @endif
        <div><strong>Tanggal Cetak:</strong> {{ date('d/m/Y H:i') }}</div>
        <div><strong>Jumlah Data:</strong> {{ $data->count() }} baris</div>
    </div>

    <div class="summary">
        @if($type === 'kib')
            <span>Jumlah Data: {{ $summary['transactions'] ?? 0 }}</span>
            <span>{{ $summary['total_label'] ?? 'Jumlah Harga (Rp)' }}: Rp {{ number_format($summary['total_value'] ?? 0, 0, ',', '.') }}</span>
        @elseif($type === 'inventory')
            <span>Total Unit: {{ $summary['rows'] ?? 0 }}</span>
            @foreach(\App\Support\AssetCondition::all() as $value => $label)
                <span>{{ $label }}: {{ $summary['conditions'][$value] ?? 0 }}</span>
            @endforeach
        @elseif($type === 'loan')
            @foreach(\App\Models\Loan::STATUS_META as $value => $meta)
                <span>{{ $meta['label'] }}: {{ $summary['statuses'][$value] ?? 0 }}</span>
            @endforeach
            <span>Terlambat: {{ $summary['overdue'] ?? 0 }}</span>
        @elseif($type === 'condition')
            <span>Jumlah Perubahan: {{ $summary['transactions'] ?? 0 }}</span>
            @foreach(\App\Support\AssetCondition::all() as $value => $label)
                <span>Ke {{ $label }}: {{ $summary['conditions'][$value] ?? 0 }}</span>
            @endforeach
        @else
            <span>Jumlah Transaksi: {{ $summary['transactions'] ?? 0 }}</span>
            <span>Total Kuantitas: {{ $summary['quantity'] ?? 0 }}</span>
        @endif
    </div>

    @if($type === 'kib' && !empty($kibKey))
        @include('reports.partials.kib_table')
    @else
    <table>
        <thead>
            @if($type === 'inventory')
                <tr>
                    <th>#</th>
                    <th>Kode Barang</th>
                    <th>No. Unit</th>
                    <th>No. Seri</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Jumlah/Stok</th>
                    <th>Kondisi</th>
                    <th>Status Unit</th>
                    <th>Lokasi</th>
                    <th>Jurusan</th>
                </tr>
            @elseif($type === 'incoming')
                <tr>
                    <th>#</th>
                    <th>No. Transaksi</th>
                    <th>Barang</th>
                    <th>Jumlah</th>
                    <th>Asal / Sumber</th>
                    <th>Tanggal Masuk</th>
                    <th>Pencatat</th>
                </tr>
            @elseif($type === 'outgoing')
                <tr>
                    <th>#</th>
                    <th>No. Transaksi</th>
                    <th>Barang</th>
                    <th>Jumlah</th>
                    <th>Alasan Keluar</th>
                    <th>Tanggal Keluar</th>
                    <th>Pencatat</th>
                </tr>
            @elseif($type === 'distribution')
                <tr>
                    <th>#</th>
                    <th>No. Distribusi</th>
                    <th>Barang</th>
                    <th>Jumlah</th>
                    <th>Lokasi Tujuan</th>
                    <th>Jurusan Penerima</th>
                    <th>Tanggal</th>
                </tr>
            @elseif($type === 'submission')
                <tr>
                    <th>#</th>
                    <th>No. Pengajuan</th>
                    <th>Judul</th>
                    <th>Jurusan</th>
                    <th>Pengaju</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                </tr>
            @elseif($type === 'loan')
                <tr>
                    <th>#</th>
                    <th>No. Peminjaman</th>
                    <th>Barang</th>
                    <th>No. Unit</th>
                    <th>Peminjam</th>
                    <th>Jurusan</th>
                    <th>Tanggal Pinjam</th>
                    <th>Rencana Kembali</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                    <th>Hari Terlambat</th>
                </tr>
            @elseif($type === 'condition')
                <tr>
                    <th>#</th>
                    <th>Barang</th>
                    <th>No. Unit</th>
                    <th>Dari Kondisi</th>
                    <th>Ke Kondisi</th>
                    <th>Tanggal Perubahan</th>
                    <th>Pencatat</th>
                    <th>Catatan</th>
                </tr>
            @endif
        </thead>
        <tbody>
            @forelse($data as $idx => $row)
                @if($type === 'inventory')
                    @php
                        $isUnit = $row->isIndividual() && $row->assetUnits !== null && $row->assetUnits->isNotEmpty();
                        $unitRows = $isUnit
                            ? $row->assetUnits->filter(fn ($unit) => $showDisposed || $unit->current_status !== 'disposed')->values()
                            : collect([null]);
                        $rowNo = $loop->index + 1;
                    @endphp
                    @foreach($unitRows as $unit)
                        <tr>
                            <td>{{ $rowNo++ }}</td>
                            <td>{{ $row->code }}</td>
                            <td>{{ $unit?->unit_inventory_number ?: ($row->inventory_number ?: '-') }}</td>
                            <td>{{ $unit?->serial_number ?: ($row->serial_number ?: '-') }}</td>
                            <td>{{ $row->name }}</td>
                            <td>{{ $row->category }}</td>
                            <td class="num">{{ $unit ? '1 '.$row->unit : $row->stock.' '.$row->unit }}</td>
                            <td>{{ $unit?->current_condition ? \App\Support\AssetCondition::label($unit->current_condition) : \App\Support\AssetCondition::label($row->current_condition) }}</td>
                            <td>{{ \App\Models\AssetUnit::STATUS_LABELS[$unit?->current_status ?: $row->current_status] ?? \App\Support\AssetCondition::label($unit?->current_status ?: $row->current_status) }}</td>
                            <td>{{ $unit?->location?->name ?: $row->location?->name ?: '-' }}</td>
                            <td>{{ \App\Support\Departments::display($row->department) }}</td>
                        </tr>
                    @endforeach
                @elseif($type === 'incoming')
                    <tr>
                        <td>{{ $idx + 1 }}</td>
                        <td>{{ $row->transaction_number }}</td>
                        <td>{{ $row->item->name ?? '-' }}</td>
                        <td class="num">{{ $row->quantity }}</td>
                        <td>{{ ucfirst($row->source) }} ({{ $row->source_origin ?? '-' }})</td>
                        <td>{{ $row->entry_date->format('d/m/Y') }}</td>
                        <td>{{ $row->user->name ?? '-' }}</td>
                    </tr>
                @elseif($type === 'outgoing')
                    <tr>
                        <td>{{ $idx + 1 }}</td>
                        <td>{{ $row->transaction_number }}</td>
                        <td>{{ $row->item->name ?? '-' }}</td>
                        <td class="num">{{ $row->quantity }}</td>
                        <td>{{ $row->reason }}</td>
                        <td>{{ $row->exit_date->format('d/m/Y') }}</td>
                        <td>{{ $row->user->name ?? '-' }}</td>
                    </tr>
                @elseif($type === 'distribution')
                    <tr>
                        <td>{{ $idx + 1 }}</td>
                        <td>{{ $row->distribution_number }}</td>
                        <td>{{ $row->item->name ?? '-' }}</td>
                        <td class="num">{{ $row->quantity }}</td>
                        <td>{{ $row->toLocation->name ?? '-' }}</td>
                        <td>{{ $row->recipient_department ? \App\Support\Departments::display($row->recipient_department) : '-' }}</td>
                        <td>{{ $row->distribution_date->format('d/m/Y') }}</td>
                    </tr>
                @elseif($type === 'submission')
                    <tr>
                        <td>{{ $idx + 1 }}</td>
                        <td>{{ $row->submission_number }}</td>
                        <td>{{ $row->title }}</td>
                        <td>{{ \App\Support\Departments::display($row->department) }}</td>
                        <td>{{ $row->user->name ?? '-' }}</td>
                        <td>{{ \App\Models\Submission::statusLabel($row->status) }}</td>
                        <td>{{ $row->created_at->format('d/m/Y') }}</td>
                    </tr>
                @elseif($type === 'loan')
                    <tr>
                        <td>{{ $idx + 1 }}</td>
                        <td>{{ $row->loan_number }}</td>
                        <td>{{ $row->item->name ?? '-' }}</td>
                        <td>{{ $row->assetUnit->unit_inventory_number ?? '-' }}</td>
                        <td>{{ $row->borrower_name }}</td>
                        <td>{{ \App\Support\Departments::display($row->borrower_department) }}</td>
                        <td>{{ $row->loan_date?->format('d/m/Y') ?? '-' }}</td>
                        <td>{{ $row->due_date?->format('d/m/Y') ?? '-' }}</td>
                        <td>{{ $row->return_date?->format('d/m/Y') ?? '-' }}</td>
                        <td>{{ \App\Models\Loan::STATUS_META[$row->effective_status]['label'] ?? $row->effective_status }}</td>
                        <td class="num">{{ $row->lateDays() }}</td>
                    </tr>
                @elseif($type === 'condition')
                    <tr>
                        <td>{{ $idx + 1 }}</td>
                        <td>{{ $row->item->name ?? '-' }}</td>
                        <td>{{ $row->assetUnit->unit_inventory_number ?? ($row->item->inventory_number ?? '-') }}</td>
                        <td>{{ \App\Support\AssetCondition::label($row->from_condition) ?? '-' }}</td>
                        <td>{{ \App\Support\AssetCondition::label($row->to_condition) ?? '-' }}</td>
                        <td>{{ $row->recorded_at?->format('d/m/Y H:i') ?? '-' }}</td>
                        <td>{{ $row->user->name ?? '-' }}</td>
                        <td>{{ $row->notes ?? '-' }}</td>
                    </tr>
                @endif
            @empty
                <tr class="empty-row">
                    <td colspan="11">Tidak ada data laporan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="signature">
        <div class="block">
            <div>Mengetahui,</div>
            <div class="empty"></div>
            <div style="text-decoration: underline;">Kepala Sekolah</div>
        </div>
        <div class="block">
            <div>Disusun oleh,</div>
            <div class="empty"></div>
            <div style="text-decoration: underline;">Petugas Sarpras / Logistik</div>
        </div>
    </div>
    @endif
</body>
</html>
