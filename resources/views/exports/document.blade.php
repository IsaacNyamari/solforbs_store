{{-- PDF export on the store letterhead (rendered by dompdf). --}}
@php
    $logo = $letterhead['logo_path'] ? 'data:image/png;base64,' . base64_encode((string) file_get_contents($letterhead['logo_path'])) : null;
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $document->title }}</title>
    <style>
        @page { margin: 34px 38px 46px; }
        * { box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 9.5px; color: #27272a; margin: 0; }
        .letterhead { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        .letterhead td { vertical-align: top; padding: 0; }
        .logo { max-height: 74px; max-width: 220px; }
        .store-name { font-size: 20px; font-weight: bold; color: #0f766e; }
        .tagline { margin-top: 4px; font-size: 9px; font-style: italic; color: #0f766e; }
        .contact { float: right; border-collapse: collapse; }
        .contact td { padding: 1px 0 1px 10px; font-size: 9px; color: #3f3f46; }
        .contact td.label { font-weight: bold; color: #0f766e; }
        .title-bar { background: #0f766e; color: #fff; text-align: center; font-size: 13px; font-weight: bold; padding: 8px 10px; }
        .meta { width: 100%; border-collapse: collapse; color: #71717a; font-size: 8.5px; }
        .meta td { padding: 4px 0; }
        .rule { border-top: 2px solid #0f766e; border-bottom: 1px solid #99f6e4; height: 2px; margin-bottom: 12px; }
        h2 { font-size: 11px; color: #0f766e; margin: 14px 0 6px; text-transform: uppercase; letter-spacing: .4px; }
        table.data { width: 100%; border-collapse: collapse; table-layout: fixed; }
        table.data th { background: #f4f4f5; font-size: 8.5px; text-transform: uppercase; text-align: left; padding: 7px 6px; color: #27272a; border-bottom: 1px solid #e4e4e7; }
        table.data td { padding: 4px 6px; border-bottom: 1px solid #f0f0f2; overflow: hidden; word-wrap: break-word; }
        table.data tr { page-break-inside: avoid; }
        table.data .num { text-align: right; white-space: nowrap; }
        .section { background: #f0fdfa; color: #115e59; font-weight: bold; font-size: 10px; padding: 6px; margin-top: 10px; border-left: 3px solid #0f766e; page-break-after: avoid; }
        .footnote { margin-top: 10px; color: #3f3f46; }
        .pay { margin-top: 16px; border: 1.5px solid #0f766e; padding: 12px 14px; page-break-inside: avoid; }
        .pay h3 { margin: 0 0 6px; font-size: 11px; color: #0f766e; }
        .pay p { margin: 0; line-height: 1.6; }
        .footer { position: fixed; bottom: -30px; left: 0; right: 0; text-align: center; font-size: 8px; color: #a1a1aa; }
        @foreach ($document->tables as $tableIndex => $table)
            @php
                $totalWidth = array_sum(array_map(fn ($column) => $column['width'] ?? 15, $table->columns));
            @endphp
            @foreach ($table->columns as $index => $column)
                .t{{ $tableIndex }}c{{ $index }} { width: {{ round(($column['width'] ?? 15) / $totalWidth * 100, 2) }}%; }
            @endforeach
        @endforeach
    </style>
</head>
<body>
    <div class="footer">
        {{ $letterhead['name'] }} &middot; {{ $document->title }} &middot; printed {{ $printedAt->format('d M Y, H:i') }}
    </div>

    <table class="letterhead">
        <tr>
            <td style="width: 55%;">
                @if ($logo)
                    <img src="{{ $logo }}" class="logo" alt="">
                @else
                    <div class="store-name">{{ $letterhead['name'] }}</div>
                @endif
                @if ($letterhead['tagline'])
                    <div class="tagline">{{ $letterhead['tagline'] }}</div>
                @endif
            </td>
            <td>
                <table class="contact">
                    @if ($letterhead['address'])
                        <tr><td class="label">Address</td><td>{{ $letterhead['address'] }}</td></tr>
                    @endif
                    @if ($letterhead['phone'])
                        <tr><td class="label">Tel</td><td>{{ $letterhead['phone'] }}</td></tr>
                    @endif
                    @if ($letterhead['email'])
                        <tr><td class="label">Email</td><td>{{ $letterhead['email'] }}</td></tr>
                    @endif
                    <tr><td class="label">Web</td><td>{{ $letterhead['website'] }}</td></tr>
                </table>
            </td>
        </tr>
    </table>

    <div class="title-bar">{{ $letterhead['name'] }} - {{ $document->title }}</div>
    <table class="meta">
        <tr>
            <td>{{ $document->subtitle }}</td>
            <td style="text-align: right;">{{ $printedAt->format('d M Y') }}</td>
        </tr>
    </table>
    <div class="rule"></div>

    @foreach ($document->tables as $tableIndex => $table)
        @if ($table->heading)
            <h2>{{ $table->heading }}</h2>
        @endif

        @php
            $chunkSize = 80;
            $inTable = false;
            $rowsInTable = 0;
        @endphp
        @foreach ($table->rows() as $row)
            @if (\App\Services\Exports\ExportTable::isSection($row) || ! $inTable || $rowsInTable >= $chunkSize)
                @if ($inTable)
                    </tbody></table>
                @endif
                @if (\App\Services\Exports\ExportTable::isSection($row))
                    <div class="section">{{ $row['_section'] }}</div>
                @endif
                <table class="data">
                    @if (\App\Services\Exports\ExportTable::isSection($row) || ! $inTable)
                        <tr>
                            @foreach ($table->columns as $index => $column)
                                <th class="t{{ $tableIndex }}c{{ $index }} {{ $table->isNumeric($index) ? 'num' : '' }}">{{ $column['label'] }}</th>
                            @endforeach
                        </tr>
                    @endif
                    <tbody>
                @php
                    $inTable = true;
                    $rowsInTable = 0;
                @endphp
                @if (\App\Services\Exports\ExportTable::isSection($row))
                    @continue
                @endif
            @endif
            <tr>
                @foreach ($table->columns as $index => $column)
                    <td class="t{{ $tableIndex }}c{{ $index }} {{ $table->isNumeric($index) ? 'num' : '' }}">{{ $table->display($index, $row[$index] ?? null) }}</td>
                @endforeach
            </tr>
            @php
                $rowsInTable++;
            @endphp
        @endforeach
        @if ($inTable)
            </tbody></table>
        @else
            <p class="footnote">No records.</p>
        @endif

        @if ($table->footnote)
            <p class="footnote">{{ $table->footnote }}</p>
        @endif
    @endforeach

    @if ($document->showPayment)
        <div class="pay">
            <h3>HOW TO PAY</h3>
            <p>{!! nl2br(e($letterhead['payment'])) !!}</p>
            <p>Order online at <strong>{{ $letterhead['website'] }}</strong></p>
            <h3 style="margin-top: 10px;">DELIVERY</h3>
            <p>{{ $letterhead['delivery'] }}</p>
        </div>
    @endif
</body>
</html>
