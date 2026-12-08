@php
    $kibCols = \App\Support\KibReportSchema::columns($kibKey);
    $kibNumeric = \App\Support\KibReportSchema::numericIndexes($kibKey);
    $priceColIdx = \App\Support\KibReportSchema::priceColumnIndex($kibKey);
    $totalField = \App\Support\KibReportSchema::totalField($kibKey);
    $totalLabel = \App\Support\KibReportSchema::totalLabel($kibKey);
    $totalValue = (int) $data->sum($totalField);
    $colCount = count($kibCols);
@endphp

<table>
    <thead>
        <tr>
            @foreach($kibCols as $colLabel)
                <th style="text-align: center;">{{ $colLabel }}</th>
            @endforeach
        </tr>
        <tr>
            @foreach($kibCols as $i => $colLabel)
                <th style="text-align: center; font-size: 9px; background-color: #fafafa;">{{ $i + 1 }}</th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        @forelse($data as $idx => $row)
            @php $vals = \App\Support\KibReportSchema::rowValues($kibKey, $row, $idx + 1, true); @endphp
            <tr>
                @foreach($vals as $cIdx => $val)
                    <td class="{{ in_array($cIdx, $kibNumeric, true) ? 'num' : '' }}" @if($cIdx === 0) style="text-align: center;" @endif>{{ $val }}</td>
                @endforeach
            </tr>
        @empty
            <tr class="empty-row">
                <td colspan="{{ $colCount }}" style="text-align: center;">Tidak ada data KIB.</td>
            </tr>
        @endforelse
        @if($data->isNotEmpty())
            <tr style="font-weight: bold; background-color: #f9f9f9;">
                <td colspan="{{ $priceColIdx }}" style="text-align: right;">{{ $totalLabel }}</td>
                <td class="num">{{ number_format($totalValue, 0, ',', '.') }}</td>
                @if($colCount - $priceColIdx - 1 > 0)
                    <td colspan="{{ $colCount - $priceColIdx - 1 }}"></td>
                @endif
            </tr>
        @endif
    </tbody>
</table>

<table style="width: 100%; border: none; margin-top: 28px;">
    <tr>
        <td style="border: none; width: 50%; text-align: center; vertical-align: top;">
            <div>&nbsp;</div>
            <div>Mengetahui,</div>
            <div><strong>Kepala SKPD</strong></div>
            <div style="height: 55px;"></div>
            <div style="text-decoration: underline; font-weight: bold;">{{ config('siils.kib_kepala_skpd_nama') }}</div>
            <div>NIP. {{ config('siils.kib_kepala_skpd_nip') }}</div>
        </td>
        <td style="border: none; width: 50%; text-align: center; vertical-align: top;">
            <div>{{ config('siils.kib_report_city', 'Sukatani') }}, {{ now()->translatedFormat('d F Y') }}</div>
            <div>&nbsp;</div>
            <div><strong>Pengurus Barang</strong></div>
            <div style="height: 55px;"></div>
            <div style="text-decoration: underline; font-weight: bold;">{{ config('siils.kib_pengurus_barang_nama') }}</div>
            <div>NIP. {{ config('siils.kib_pengurus_barang_nip') }}</div>
        </td>
    </tr>
</table>
