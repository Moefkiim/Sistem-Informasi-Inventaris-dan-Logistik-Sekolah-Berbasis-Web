@extends('layouts.app')

@section('title', 'Laporan')
@section('header-title', 'Laporan')

@php
    use Illuminate\Support\Arr;

    $q = request()->query();
    $isKajur = auth()->user()->isKajur();
    $isSarpras = auth()->user()->isSarpras();
    $hasActiveFilters = (bool) (
        $filters['start_date'] || $filters['end_date'] || $filters['location_id']
        || $filters['condition'] || $filters['unit_status'] || $filters['status']
        || $filters['item'] || $filters['tahun'] || $filters['jenis_aset']
        || (! $isKajur && $filters['department'])
    );
    $exportParams = array_merge($q, ['type' => $type]);
    if ($type === 'kib' && $kibKey) {
        $exportParams['kib'] = $kibKey;
    }

    $conditionLabels = \App\Support\AssetCondition::all();
    $statusLabels = \App\Models\AssetUnit::STATUS_LABELS;
    $statusColors = \App\Models\AssetUnit::STATUS_BADGE_COLORS;
    $loanStatusMeta = \App\Models\Loan::STATUS_META;
    $totalRows = $data instanceof \Illuminate\Pagination\LengthAwarePaginator ? $data->total() : $data->count();
@endphp

@push('styles')
<style>
    .report-table thead th { position: sticky; top: 0; z-index: 2; background-color: #f9fafb; box-shadow: inset 0 -1px 0 #e4e6ef; }
    .report-table tbody tr:hover { background-color: #f9fafb; }
    .filter-card .form-label { font-size: 0.8rem; }
    .empty-dash { color: #b5b5c3; }
</style>
@endpush

@section('content')
<x-page-header title="Laporan" />

{{-- Kartu Filter --}}
<div class="card border-0 shadow-sm mb-5 filter-card">
    <div class="card-body p-5 p-lg-7">
        <form action="{{ route('reports.index') }}" method="GET" class="row g-3 align-items-end" data-disable-on-submit data-ui-filter>
            <div class="col-12 col-md-6 col-lg-3">
                <label class="form-label fw-bold" for="filter-type">Jenis Laporan</label>
                <select id="filter-type" name="type" class="form-select form-select-solid" onchange="this.form.submit()">
                    @foreach(\App\Support\ReportTypes::titles($isSarpras) as $value => $label)
                        <option value="{{ $value }}" {{ $type === $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            @if($isSarpras)
                <div class="col-12 col-md-6 col-lg-3">
                    <label class="form-label fw-bold" for="filter-kib">Filter KIB</label>
                    <select id="filter-kib" name="kib" class="form-select form-select-solid"
                            onchange="if (this.value) { document.getElementById('filter-type').value = 'kib'; this.form.submit(); } else if (document.getElementById('filter-type').value === 'kib') { document.getElementById('filter-type').value = 'inventory'; this.form.submit(); }">
                        <option value="">-- Pilih KIB --</option>
                        @foreach(\App\Support\KibReportSchema::options() as $kibVal => $kibLabel)
                            <option value="{{ $kibVal }}" {{ $kibKey === $kibVal ? 'selected' : '' }}>{{ $kibLabel }}</option>
                        @endforeach
                    </select>
                </div>
            @endif

            @if($type === 'kib')
                <div class="col-12 col-md-4 col-lg-2">
                    <label class="form-label fw-bold" for="filter-tahun">Tahun</label>
                    <select id="filter-tahun" name="tahun" class="form-select form-select-solid">
                        <option value="">Semua Tahun</option>
                        @foreach($kibYears as $yr)
                            <option value="{{ $yr }}" {{ (string) $filters['tahun'] === (string) $yr ? 'selected' : '' }}>{{ $yr }}</option>
                        @endforeach
                    </select>
                </div>

                @if($kibKey === 'kib_e')
                    <div class="col-12 col-md-4 col-lg-2">
                        <label class="form-label fw-bold" for="filter-jenis-aset">Kelompok</label>
                        <select id="filter-jenis-aset" name="jenis_aset" class="form-select form-select-solid">
                            <option value="">Semua</option>
                            @foreach(\App\Models\KibE::JENIS_ASET_LABELS as $jVal => $jLabel)
                                <option value="{{ $jVal }}" {{ $filters['jenis_aset'] === $jVal ? 'selected' : '' }}>{{ $jLabel }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div class="col-12 col-md-4 col-lg-3">
                    <label class="form-label fw-bold" for="filter-kib-search">Pencarian</label>
                    <input type="search" id="filter-kib-search" name="item" class="form-control form-control-solid" value="{{ $filters['item'] }}" placeholder="Nama, kode, merk, lokasi...">
                </div>
            @else
                <div class="col-12 col-md-6 col-lg-4">
                    <label class="form-label fw-bold" for="filter-daterange">Rentang Tanggal</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0"><i class="bi bi-calendar3 text-primary"></i></span>
                        <input type="text" id="filter-daterange" class="form-control form-control-solid js-daterangepicker" placeholder="Semua tanggal..." readonly />
                        <input type="hidden" name="start_date" value="{{ $filters['start_date'] }}">
                        <input type="hidden" name="end_date" value="{{ $filters['end_date'] }}">
                    </div>
                    <div class="d-flex flex-wrap gap-1 mt-2">
                        @foreach($datePresets as $preset)
                            <a href="{{ route('reports.index', $preset['query']) }}" class="btn btn-sm btn-light-primary py-0 px-2" style="font-size: 0.75rem;">{{ $preset['label'] }}</a>
                        @endforeach
                    </div>
                </div>

                <div class="col-12 col-md-6 col-lg-3">
                    <label class="form-label fw-bold" for="filter-department">Jurusan</label>
                    @if($isKajur)
                        <div class="d-flex align-items-center gap-2 form-control form-control-solid bg-light">
                            <i class="bi bi-lock-fill text-muted"></i>
                            <span class="fw-bold">Jurusan: {{ $departmentLabel ?? $department }}</span>
                        </div>
                    @else
                        <select id="filter-department" name="department" class="form-select form-select-solid">
                            <option value="">Semua Jurusan</option>
                            @foreach(config('departments') as $code => $name)
                                <option value="{{ $code }}" {{ $filters['department'] === $code ? 'selected' : '' }}>{{ $name }} ({{ $code }})</option>
                            @endforeach
                        </select>
                    @endif
                </div>
            @endif

            @if($type === 'inventory')
                <div class="col-12 col-md-4 col-lg-3">
                    <label class="form-label fw-bold" for="filter-location">Lokasi</label>
                    <select id="filter-location" name="location_id" class="form-select form-select-solid">
                        <option value="">Semua Lokasi</option>
                        @foreach($locations as $location)
                            <option value="{{ $location->id }}" {{ (string) $filters['location_id'] === (string) $location->id ? 'selected' : '' }}>{{ $location->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-4 col-lg-3">
                    <label class="form-label fw-bold" for="filter-condition">Kondisi</label>
                    <select id="filter-condition" name="condition" class="form-select form-select-solid">
                        <option value="">Semua Kondisi</option>
                        @foreach($conditionLabels as $value => $label)
                            <option value="{{ $value }}" {{ $filters['condition'] === $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-4 col-lg-3">
                    <label class="form-label fw-bold" for="filter-unit-status">Status Unit</label>
                    <select id="filter-unit-status" name="unit_status" class="form-select form-select-solid">
                        <option value="">Semua Status</option>
                        @foreach($statusLabels as $value => $label)
                            <option value="{{ $value }}" {{ $filters['unit_status'] === $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            @endif

            @if($type === 'submission')
                <div class="col-12 col-md-4 col-lg-3">
                    <label class="form-label fw-bold" for="filter-status">Status Pengajuan</label>
                    <select id="filter-status" name="status" class="form-select form-select-solid">
                        <option value="">Semua Status</option>
                        @foreach(['draft' => 'Draft', 'submitted' => 'Diajukan', 'reviewed_sarpras' => 'Diperiksa Sarpras', 'approved' => 'Disetujui', 'rejected' => 'Ditolak', 'cancelled' => 'Dibatalkan'] as $value => $label)
                            <option value="{{ $value }}" {{ $filters['status'] === $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            @endif

            @if($type === 'loan')
                <div class="col-12 col-md-4 col-lg-3">
                    <label class="form-label fw-bold" for="filter-status">Status Peminjaman</label>
                    <select id="filter-status" name="status" class="form-select form-select-solid">
                        <option value="">Semua Status</option>
                        @foreach($loanStatusMeta as $value => $meta)
                            <option value="{{ $value }}" {{ $filters['status'] === $value ? 'selected' : '' }}>{{ $meta['label'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-4 col-lg-3">
                    <label class="form-label fw-bold" for="filter-item">Barang / Unit</label>
                    <input type="search" id="filter-item" name="item" class="form-control form-control-solid" value="{{ $filters['item'] }}" placeholder="Cari nama/kode barang atau nomor unit">
                </div>
            @endif

            @if($type === 'condition')
                <div class="col-12 col-md-4 col-lg-3">
                    <label class="form-label fw-bold" for="filter-condition">Kondisi Tujuan</label>
                    <select id="filter-condition" name="condition" class="form-select form-select-solid">
                        <option value="">Semua Kondisi</option>
                        @foreach($conditionLabels as $value => $label)
                            <option value="{{ $value }}" {{ $filters['condition'] === $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div class="col-12 col-lg-auto ms-lg-auto">
                <div class="d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-funnel me-1"></i> Filter
                    </button>
                    <a href="{{ route('reports.index', $type === 'kib' ? ['type' => 'kib', 'kib' => $kibKey] : ['type' => $type]) }}" class="btn btn-light">
                        <i class="bi bi-arrow-counterclockwise me-1"></i> Setel Ulang
                    </a>
                    <div class="dropdown">
                        <button class="btn btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-download me-1"></i> Ekspor
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="{{ route('reports.pdf', $exportParams) }}">
                                    <i class="bi bi-file-earmark-pdf me-2 text-danger"></i> Unduh PDF
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('reports.excel', $exportParams) }}">
                                    <i class="bi bi-file-earmark-excel me-2 text-success"></i> Unduh Excel
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('reports.index', array_merge($exportParams, ['export' => 'print'])) }}" target="_blank" rel="noopener">
                                    <i class="bi bi-printer me-2 text-dark"></i> Cetak
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </form>

        {{-- Chip filter aktif --}}
        <div class="d-flex flex-wrap align-items-center gap-2 mt-4">
            <span class="text-muted fs-7 fw-bold me-1">Filter aktif:</span>
            @php $anyChip = false; @endphp

            @if(! $isKajur && $filters['department'])
                @php $anyChip = true; @endphp
                <x-filter-chip label="Jurusan" :value="$departmentLabel ?? $filters['department']" :remove-url="route('reports.index', array_merge(Arr::except($q, ['department', 'page']), ['type' => $type]))" />
            @endif
            @if($filters['start_date'] || $filters['end_date'])
                @php $anyChip = true; @endphp
                <x-filter-chip label="Periode" :value="($filters['start_date'] ?: '…').' s/d '.($filters['end_date'] ?: '…')" :remove-url="route('reports.index', array_merge(Arr::except($q, ['start_date', 'end_date', 'page']), ['type' => $type]))" />
            @endif
            @if($filters['location_id'])
                @php $anyChip = true; @endphp
                <x-filter-chip label="Lokasi" :value="$locations->firstWhere('id', $filters['location_id'])?->name ?? '—'" :remove-url="route('reports.index', array_merge(Arr::except($q, ['location_id', 'page']), ['type' => $type]))" />
            @endif
            @if($filters['condition'])
                @php $anyChip = true; @endphp
                <x-filter-chip label="{{ $type === 'condition' ? 'Kondisi Tujuan' : 'Kondisi' }}" :value="$conditionLabels[$filters['condition']] ?? $filters['condition']" :remove-url="route('reports.index', array_merge(Arr::except($q, ['condition', 'page']), ['type' => $type]))" />
            @endif
            @if($filters['unit_status'])
                @php $anyChip = true; @endphp
                <x-filter-chip label="Status Unit" :value="$statusLabels[$filters['unit_status']] ?? $filters['unit_status']" :remove-url="route('reports.index', array_merge(Arr::except($q, ['unit_status', 'page']), ['type' => $type]))" />
            @endif
            @if($filters['status'])
                @php $anyChip = true; @endphp
                <x-filter-chip label="Status" :value="$type === 'loan' ? ($loanStatusMeta[$filters['status']]['label'] ?? $filters['status']) : \App\Models\Submission::statusLabel($filters['status'])" :remove-url="route('reports.index', array_merge(Arr::except($q, ['status', 'page']), ['type' => $type]))" />
            @endif
            @if($type === 'kib' && $kibKey)
                @php $anyChip = true; @endphp
                <x-filter-chip label="KIB" :value="\App\Support\KibReportSchema::label($kibKey)" :remove-url="route('reports.index', ['type' => 'inventory'])" />
            @endif
            @if($filters['tahun'])
                @php $anyChip = true; @endphp
                <x-filter-chip label="Tahun" :value="(string) $filters['tahun']" :remove-url="route('reports.index', array_merge(Arr::except($q, ['tahun', 'page']), ['type' => $type, 'kib' => $kibKey]))" />
            @endif
            @if($filters['jenis_aset'])
                @php $anyChip = true; @endphp
                <x-filter-chip label="Kelompok" :value="\App\Models\KibE::JENIS_ASET_LABELS[$filters['jenis_aset']] ?? $filters['jenis_aset']" :remove-url="route('reports.index', array_merge(Arr::except($q, ['jenis_aset', 'page']), ['type' => $type, 'kib' => $kibKey]))" />
            @endif
            @if($filters['item'])
                @php $anyChip = true; @endphp
                <x-filter-chip label="Barang/Unit" :value="$filters['item']" :remove-url="route('reports.index', array_merge(Arr::except($q, ['item', 'page']), ['type' => $type]))" />
            @endif

            @unless($anyChip)
                <span class="text-muted fs-7">Tidak ada filter tambahan</span>
            @endunless
        </div>
    </div>
</div>

{{-- Kartu Hasil --}}
<div class="card border-0 shadow-sm">
    <div class="card-header border-0 pt-6 pb-0">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
            <div>
                <h3 class="fw-bolder mb-1">{{ $reportTitle }}</h3>
                <p class="text-muted fs-7 mb-0">{{ $filterSummary }}</p>
            </div>
        </div>
    </div>
    <div class="card-body pt-5">
        {{-- Kartu ringkasan --}}
        <div class="row g-4 mb-6">
            @if($type === 'kib')
                <div class="col-6 col-lg-3">
                    <div class="border border-gray-300 border-dashed rounded p-4 h-100">
                        <div class="text-muted fw-bold fs-7 text-uppercase">Jumlah Data</div>
                        <div class="fs-2 fw-bolder">{{ number_format($summary['transactions'] ?? 0, 0, ',', '.') }}</div>
                    </div>
                </div>
                <div class="col-6 col-lg-5">
                    <div class="border border-gray-300 border-dashed rounded p-4 h-100">
                        <div class="text-muted fw-bold fs-7 text-uppercase">{{ $summary['total_label'] ?? 'Jumlah Harga (Rp)' }}</div>
                        <div class="fs-2 fw-bolder text-primary">Rp {{ number_format($summary['total_value'] ?? 0, 0, ',', '.') }}</div>
                    </div>
                </div>
            @elseif($type === 'inventory')
                <div class="col-6 col-lg-3">
                    <div class="border border-gray-300 border-dashed rounded p-4 h-100">
                        <div class="text-muted fw-bold fs-7 text-uppercase">Total Unit</div>
                        <div class="fs-2 fw-bolder">{{ number_format($summary['rows'] ?? 0, 0, ',', '.') }}</div>
                    </div>
                </div>
                @foreach($conditionLabels as $value => $label)
                    <div class="col-6 col-lg-3">
                        <div class="border border-gray-300 border-dashed rounded p-4 h-100">
                            <div class="text-muted fw-bold fs-7 text-uppercase">{{ $label }}</div>
                            <div class="fs-2 fw-bolder">{{ number_format($summary['conditions'][$value] ?? 0, 0, ',', '.') }}</div>
                        </div>
                    </div>
                @endforeach
                @foreach($statusLabels as $value => $label)
                    <div class="col-6 col-lg-3">
                        <div class="border border-gray-300 border-dashed rounded p-4 h-100">
                            <div class="text-muted fw-bold fs-7 text-uppercase">{{ $label }}</div>
                            <div class="fs-2 fw-bolder text-{{ $statusColors[$value] ?? 'dark' }}">{{ number_format($summary['statuses'][$value] ?? 0, 0, ',', '.') }}</div>
                        </div>
                    </div>
                @endforeach
            @elseif($type === 'loan')
                @foreach($loanStatusMeta as $value => $meta)
                    <div class="col-6 col-lg-3">
                        <div class="border border-gray-300 border-dashed rounded p-4 h-100">
                            <div class="text-muted fw-bold fs-7 text-uppercase">{{ $meta['label'] }}</div>
                            <div class="fs-2 fw-bolder text-{{ $meta['color'] }}">{{ number_format($summary['statuses'][$value] ?? 0, 0, ',', '.') }}</div>
                        </div>
                    </div>
                @endforeach
                <div class="col-6 col-lg-3">
                    <div class="border border-gray-300 border-dashed rounded p-4 h-100">
                        <div class="text-muted fw-bold fs-7 text-uppercase">Terlambat</div>
                        <div class="fs-2 fw-bolder text-danger">{{ number_format($summary['overdue'] ?? 0, 0, ',', '.') }}</div>
                    </div>
                </div>
            @elseif($type === 'condition')
                <div class="col-6 col-lg-3">
                    <div class="border border-gray-300 border-dashed rounded p-4 h-100">
                        <div class="text-muted fw-bold fs-7 text-uppercase">Jumlah Perubahan</div>
                        <div class="fs-2 fw-bolder">{{ number_format($summary['transactions'] ?? 0, 0, ',', '.') }}</div>
                    </div>
                </div>
                @foreach($conditionLabels as $value => $label)
                    <div class="col-6 col-lg-3">
                        <div class="border border-gray-300 border-dashed rounded p-4 h-100">
                            <div class="text-muted fw-bold fs-7 text-uppercase">Ke {{ $label }}</div>
                            <div class="fs-2 fw-bolder">{{ number_format($summary['conditions'][$value] ?? 0, 0, ',', '.') }}</div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="col-6 col-lg-3">
                    <div class="border border-gray-300 border-dashed rounded p-4 h-100">
                        <div class="text-muted fw-bold fs-7 text-uppercase">Jumlah Transaksi</div>
                        <div class="fs-2 fw-bolder">{{ number_format($summary['transactions'] ?? 0, 0, ',', '.') }}</div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="border border-gray-300 border-dashed rounded p-4 h-100">
                        <div class="text-muted fw-bold fs-7 text-uppercase">Total Kuantitas</div>
                        <div class="fs-2 fw-bolder">{{ number_format($summary['quantity'] ?? 0, 0, ',', '.') }}</div>
                    </div>
                </div>
            @endif
        </div>

        @if($totalRows === 0)
            @if($hasActiveFilters)
                <x-empty-state
                    icon="bi-funnel"
                    title="Tidak ada hasil untuk filter ini"
                    description="Coba longgarkan filter atau setel ulang untuk melihat seluruh data.">
                    <a href="{{ route('reports.index', ['type' => $type]) }}" class="btn btn-primary">
                        <i class="bi bi-arrow-counterclockwise me-1"></i> Setel Ulang Filter
                    </a>
                </x-empty-state>
            @else
                <x-empty-state
                    icon="bi-inbox"
                    title="Belum ada data"
                    description="Data akan muncul di sini setelah inventaris atau transaksi dicatat." />
            @endif
        @else
            <div class="table-responsive" tabindex="0" role="region" aria-label="Tabel hasil laporan">
                @if($type === 'inventory')
                    <table class="table table-hover table-row-dashed align-middle report-table fs-7 gy-3">
                        <thead class="fw-bold text-muted text-uppercase">
                            <tr>
                                <th style="width: 50px;" class="text-center">No</th>
                                <th>Kode Barang</th>
                                <th>No. Unit</th>
                                <th>No. Seri</th>
                                <th>Nama Barang</th>
                                <th>Kategori</th>
                                <th class="text-end">Jumlah/Stok</th>
                                <th>Kondisi</th>
                                <th>Status Unit</th>
                                <th>Lokasi</th>
                                <th>Jurusan</th>
                            </tr>
                        </thead>
                        <tbody class="fw-semibold text-gray-700">
                            @include('reports.partials.inventory_rows')
                        </tbody>
                    </table>
                @elseif($type === 'incoming')
                    <table class="table table-hover table-row-dashed align-middle report-table fs-7 gy-3">
                        <thead class="fw-bold text-muted text-uppercase">
                            <tr>
                                <th style="width: 50px;" class="text-center">No</th>
                                <th>No. Transaksi</th>
                                <th>Nama Barang</th>
                                <th class="text-end">Jumlah Masuk</th>
                                <th>Asal Sumber</th>
                                <th>Tanggal</th>
                                <th>Pencatat</th>
                            </tr>
                        </thead>
                        <tbody class="fw-semibold text-gray-700">
                            @foreach($data as $row)
                                <tr>
                                    <td class="text-center text-muted fw-bold">{{ ($data instanceof \Illuminate\Pagination\LengthAwarePaginator ? $data->firstItem() : 1) + $loop->index }}</td>
                                    <td>{{ $row->transaction_number }}</td>
                                    <td>{{ $row->item->name ?? '—' }}</td>
                                    <td class="text-end"><span class="badge badge-light-success">+{{ $row->quantity }} {{ $row->item->unit ?? '' }}</span></td>
                                    <td>{{ $row->source_origin ?: $row->source }}</td>
                                    <td>{{ $row->entry_date->format('d/m/Y') }}</td>
                                    <td>{{ $row->user->name ?? '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @elseif($type === 'outgoing')
                    <table class="table table-hover table-row-dashed align-middle report-table fs-7 gy-3">
                        <thead class="fw-bold text-muted text-uppercase">
                            <tr>
                                <th style="width: 50px;" class="text-center">No</th>
                                <th>No. Transaksi</th>
                                <th>Nama Barang</th>
                                <th class="text-end">Jumlah Keluar</th>
                                <th>Alasan</th>
                                <th>Tanggal</th>
                                <th>Pencatat</th>
                            </tr>
                        </thead>
                        <tbody class="fw-semibold text-gray-700">
                            @foreach($data as $row)
                                <tr>
                                    <td class="text-center text-muted fw-bold">{{ ($data instanceof \Illuminate\Pagination\LengthAwarePaginator ? $data->firstItem() : 1) + $loop->index }}</td>
                                    <td>{{ $row->transaction_number }}</td>
                                    <td>{{ $row->item->name ?? '—' }}</td>
                                    <td class="text-end"><span class="badge badge-light-danger">-{{ $row->quantity }} {{ $row->item->unit ?? '' }}</span></td>
                                    <td>{{ $row->reason }}</td>
                                    <td>{{ $row->exit_date->format('d/m/Y') }}</td>
                                    <td>{{ $row->user->name ?? '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @elseif($type === 'distribution')
                    <table class="table table-hover table-row-dashed align-middle report-table fs-7 gy-3">
                        <thead class="fw-bold text-muted text-uppercase">
                            <tr>
                                <th style="width: 50px;" class="text-center">No</th>
                                <th>No. Distribusi</th>
                                <th>Barang</th>
                                <th class="text-end">Jumlah</th>
                                <th>Lokasi Penempatan</th>
                                <th>Penerima</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody class="fw-semibold text-gray-700">
                            @foreach($data as $row)
                                <tr>
                                    <td class="text-center text-muted fw-bold">{{ ($data instanceof \Illuminate\Pagination\LengthAwarePaginator ? $data->firstItem() : 1) + $loop->index }}</td>
                                    <td>{{ $row->distribution_number }}</td>
                                    <td>{{ $row->item->name ?? '—' }}</td>
                                    <td class="text-end">{{ $row->quantity }} {{ $row->item->unit ?? '' }}</td>
                                    <td>{{ $row->toLocation->name ?? '—' }}</td>
                                    <td>{{ $row->recipient_name ?: ($row->recipient_department ? \App\Support\Departments::display($row->recipient_department) : '—') }}</td>
                                    <td>{{ $row->distribution_date->format('d/m/Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @elseif($type === 'submission')
                    <table class="table table-hover table-row-dashed align-middle report-table fs-7 gy-3">
                        <thead class="fw-bold text-muted text-uppercase">
                            <tr>
                                <th style="width: 50px;" class="text-center">No</th>
                                <th>No. Pengajuan</th>
                                <th>Pengaju</th>
                                <th>Jurusan</th>
                                <th>Judul</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody class="fw-semibold text-gray-700">
                            @foreach($data as $row)
                                <tr>
                                    <td class="text-center text-muted fw-bold">{{ ($data instanceof \Illuminate\Pagination\LengthAwarePaginator ? $data->firstItem() : 1) + $loop->index }}</td>
                                    <td>{{ $row->submission_number }}</td>
                                    <td>{{ $row->user->name ?? '—' }}</td>
                                    <td>{{ \App\Support\Departments::display($row->department) }}</td>
                                    <td>{{ $row->title }}</td>
                                    <td><x-submission-status-badge :status="$row->status" /></td>
                                    <td>{{ $row->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @elseif($type === 'loan')
                    <table class="table table-hover table-row-dashed align-middle report-table fs-7 gy-3">
                        <thead class="fw-bold text-muted text-uppercase">
                            <tr>
                                <th style="width: 50px;" class="text-center">No</th>
                                <th>No. Peminjaman</th>
                                <th>Barang</th>
                                <th>Peminjam</th>
                                <th>Jurusan</th>
                                <th>Tanggal Pinjam</th>
                                <th>Rencana Kembali</th>
                                <th>Tanggal Kembali</th>
                                <th>Status</th>
                                <th class="text-end">Hari Terlambat</th>
                            </tr>
                        </thead>
                        <tbody class="fw-semibold text-gray-700">
                            @foreach($data as $row)
                                <tr>
                                    <td class="text-center text-muted fw-bold">{{ ($data instanceof \Illuminate\Pagination\LengthAwarePaginator ? $data->firstItem() : 1) + $loop->index }}</td>
                                    <td>{{ $row->loan_number }}</td>
                                    <td>
                                        {{ $row->item->name ?? '—' }}
                                        @if($row->assetUnit)
                                            <span class="text-muted">({{ $row->assetUnit->unit_inventory_number }})</span>
                                        @endif
                                    </td>
                                    <td>{{ $row->borrower_name }}</td>
                                    <td>{{ \App\Support\Departments::display($row->borrower_department) }}</td>
                                    <td>{{ $row->loan_date?->format('d/m/Y') ?? '—' }}</td>
                                    <td>{{ $row->due_date?->format('d/m/Y') ?? '—' }}</td>
                                    <td>{{ $row->return_date?->format('d/m/Y') ?? '—' }}</td>
                                    <td><x-loan-status-badge :status="$row->effective_status" /></td>
                                    <td class="text-end">
                                        @if($row->lateDays() > 0)
                                            <span class="badge badge-light-danger">{{ $row->lateDays() }} hari</span>
                                        @else
                                            <span class="empty-dash">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @elseif($type === 'condition')
                    <table class="table table-hover table-row-dashed align-middle report-table fs-7 gy-3">
                        <thead class="fw-bold text-muted text-uppercase">
                            <tr>
                                <th style="width: 50px;" class="text-center">No</th>
                                <th>Barang / Unit</th>
                                <th>Dari</th>
                                <th>Ke</th>
                                <th>Tanggal</th>
                                <th>Pencatat</th>
                                <th>Catatan</th>
                            </tr>
                        </thead>
                        <tbody class="fw-semibold text-gray-700">
                            @foreach($data as $row)
                                <tr>
                                    <td class="text-center text-muted fw-bold">{{ ($data instanceof \Illuminate\Pagination\LengthAwarePaginator ? $data->firstItem() : 1) + $loop->index }}</td>
                                    <td>
                                        {{ $row->item->name ?? '—' }}
                                        @if($row->assetUnit)
                                            <span class="text-muted">({{ $row->assetUnit->unit_inventory_number }})</span>
                                        @endif
                                    </td>
                                    <td><span class="badge badge-light">{{ $conditionLabels[$row->from_condition] ?? $row->from_condition }}</span></td>
                                    <td><span class="badge badge-light-info">{{ $conditionLabels[$row->to_condition] ?? $row->to_condition }}</span></td>
                                    <td>{{ $row->recorded_at?->format('d/m/Y H:i') ?? '—' }}</td>
                                    <td>{{ $row->user->name ?? '—' }}</td>
                                    <td class="text-muted">{{ $row->notes ?: '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @elseif($type === 'kib' && $kibKey)
                    @php
                        $kibCols = \App\Support\KibReportSchema::columns($kibKey);
                        $kibNumeric = \App\Support\KibReportSchema::numericIndexes($kibKey);
                        $priceColIdx = \App\Support\KibReportSchema::priceColumnIndex($kibKey);
                        $colCount = count($kibCols);
                        $startNo = $data instanceof \Illuminate\Pagination\LengthAwarePaginator ? $data->firstItem() : 1;
                    @endphp
                    <table class="table table-hover table-row-dashed align-middle report-table fs-7 gy-3">
                        <thead class="fw-bold text-muted text-uppercase">
                            <tr>
                                @foreach($kibCols as $cIdx => $colLabel)
                                    <th class="{{ in_array($cIdx, $kibNumeric, true) ? 'text-end' : ($cIdx === 0 ? 'text-center' : '') }} text-nowrap">{{ $colLabel }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="fw-semibold text-gray-700">
                            @foreach($data as $idx => $row)
                                @php $vals = \App\Support\KibReportSchema::rowValues($kibKey, $row, $startNo + $idx, true); @endphp
                                <tr>
                                    @foreach($vals as $cIdx => $val)
                                        <td class="{{ in_array($cIdx, $kibNumeric, true) ? 'text-end fw-bold' : ($cIdx === 0 ? 'text-center text-muted fw-bold' : '') }}">{{ $val }}</td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="fw-bolder bg-light text-dark">
                                <td colspan="{{ $priceColIdx }}" class="text-end">{{ $summary['total_label'] ?? 'Jumlah Harga (Rp)' }}</td>
                                <td class="text-end text-primary">{{ number_format($summary['total_value'] ?? 0, 0, ',', '.') }}</td>
                                @if($colCount - $priceColIdx - 1 > 0)
                                    <td colspan="{{ $colCount - $priceColIdx - 1 }}"></td>
                                @endif
                            </tr>
                        </tfoot>
                    </table>
                @endif
            </div>

            @if($data instanceof \Illuminate\Pagination\LengthAwarePaginator)
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mt-5">
                    <div class="text-muted fs-7">
                        Menampilkan {{ $data->firstItem() }}–{{ $data->lastItem() }} dari {{ $data->total() }}
                    </div>
                    <form method="GET" action="{{ route('reports.index') }}" class="d-flex align-items-center gap-2">
                        @foreach(Arr::except($q, ['per_page', 'page']) as $key => $value)
                            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                        @endforeach
                        <label class="text-muted fs-7 mb-0" for="per-page">Baris per halaman</label>
                        <select id="per-page" name="per_page" class="form-select form-select-sm w-auto" onchange="this.form.submit()">
                            @foreach($perPageOptions as $option)
                                <option value="{{ $option }}" {{ $perPage === $option ? 'selected' : '' }}>{{ $option }}</option>
                            @endforeach
                        </select>
                    </form>
                    <div>{{ $data->links() }}</div>
                </div>
            @endif
        @endif
    </div>
</div>
@endsection
