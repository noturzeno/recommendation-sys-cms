@php
    $b = is_array($block) ? $block : [];
    $maxCols = (int) config('promotion_landing_blocks.max_items.comparison_table_columns', 8);
    $maxRows = (int) config('promotion_landing_blocks.max_items.comparison_table_rows', 32);
    $sectionTitle = old("blocks.$index.section_title", $b['section_title'] ?? '');
    $headers = old("blocks.$index.column_headers", $b['column_headers'] ?? []);
    if (! is_array($headers)) {
        $headers = [];
    }
    $headers = array_values($headers);
    while (count($headers) < 3) {
        $headers[] = '';
    }
    $headers = array_slice($headers, 0, $maxCols);

    $rows = old("blocks.$index.rows", $b['rows'] ?? []);
    if (! is_array($rows)) {
        $rows = [];
    }
    $rows = array_values($rows);
    $colCount = count($headers);
    $normalizeRow = function (array $r) use ($colCount): array {
        $cellsIn = $r['cells'] ?? [];
        if (! is_array($cellsIn)) {
            $cellsIn = [];
        }
        $cells = [];
        for ($c = 0; $c < $colCount; $c++) {
            $cell = $cellsIn[$c] ?? [];
            if (! is_array($cell)) {
                $cell = [];
            }
            $kind = ($cell['kind'] ?? 'text') === 'check' ? 'check' : 'text';
            if ($kind === 'check') {
                $cells[] = ['kind' => 'check', 'checked' => ! empty($cell['checked'])];
            } else {
                $t = $cell['text'] ?? '';
                $cells[] = ['kind' => 'text', 'text' => is_string($t) ? $t : ''];
            }
        }

        return [
            'feature_label' => is_string($r['feature_label'] ?? null) ? $r['feature_label'] : '',
            'cells' => $cells,
        ];
    };
    $rows = array_map($normalizeRow, $rows);
    $rows = array_slice($rows, 0, $maxRows);
@endphp
<div class="space-y-3">
    <div>
        <label class="block text-xs font-medium text-[#615d59] mb-1">Section title</label>
        <input type="text" name="blocks[{{ $index }}][section_title]" value="{{ $sectionTitle }}"
            class="w-full rounded-lg border border-black/10 px-3 py-2 text-sm text-[rgba(0,0,0,0.95)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]"
            placeholder="e.g. Price details">
    </div>
    <p class="text-xs text-[#a39e98]">Define column headers, then add or remove rows (up to {{ $maxRows }}).</p>
    <div class="overflow-x-auto border border-black/10 rounded-lg">
        <table class="min-w-full text-sm">
            <thead>
                <tr class="bg-[#f6f5f4]">
                    <th class="px-2 py-2 text-left text-xs font-semibold text-[#615d59] border-b border-black/10">Feature</th>
                    @foreach($headers as $hi => $h)
                        <th class="px-2 py-2 text-left text-xs font-semibold text-[#615d59] border-b border-black/10 min-w-[100px]">
                            <input type="text" name="blocks[{{ $index }}][column_headers][{{ $hi }}]" value="{{ $h }}"
                                class="w-full rounded border border-black/10 px-2 py-1 text-xs text-[rgba(0,0,0,0.95)]" placeholder="Column {{ $hi + 1 }}">
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody data-promo-table-body>
                @foreach($rows as $ri => $row)
                    <tr class="border-b border-black/10 align-top" data-promo-table-row>
                        <td class="px-2 py-2 align-top">
                            <div class="flex flex-col gap-1">
                                <input type="text" name="blocks[{{ $index }}][rows][{{ $ri }}][feature_label]" value="{{ $row['feature_label'] }}"
                                    class="w-full rounded border border-black/10 px-2 py-1 text-xs text-[rgba(0,0,0,0.95)]">
                                <button type="button" data-promo-remove-table-row
                                    class="text-xs text-red-700 hover:underline self-start">Remove row</button>
                            </div>
                        </td>
                        @foreach($row['cells'] as $ci => $cell)
                            <td class="px-2 py-2">
                                <select name="blocks[{{ $index }}][rows][{{ $ri }}][cells][{{ $ci }}][kind]" class="w-full rounded border border-black/10 px-1 py-1 text-xs mb-1 text-[rgba(0,0,0,0.95)]">
                                    <option value="text" @selected(($cell['kind'] ?? 'text') === 'text')>Text</option>
                                    <option value="check" @selected(($cell['kind'] ?? '') === 'check')>Check</option>
                                </select>
                                <input type="text" name="blocks[{{ $index }}][rows][{{ $ri }}][cells][{{ $ci }}][text]" value="{{ ($cell['kind'] ?? '') === 'check' ? '' : ($cell['text'] ?? '') }}"
                                    class="w-full rounded border border-black/10 px-2 py-1 text-xs text-[rgba(0,0,0,0.95)] cell-text-input" placeholder="Value">
                                <label class="inline-flex items-center gap-1 text-xs text-[#615d59] mt-1">
                                    <input type="checkbox" name="blocks[{{ $index }}][rows][{{ $ri }}][cells][{{ $ci }}][checked]" value="1" @checked(! empty($cell['checked']))
                                        class="rounded border-black/20 cell-check-input">
                                    Checked
                                </label>
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <p class="text-xs text-[#a39e98] {{ count($rows) ? 'hidden' : '' }}" data-promo-table-empty-hint>No rows yet. Use “Add row” below.</p>
    <button type="button" data-promo-add-table-row data-table-row-max="{{ $maxRows }}"
        class="inline-flex items-center px-3 py-2 rounded-lg border border-black/10 text-xs font-semibold text-[rgba(0,0,0,0.95)] hover:bg-[#f6f5f4] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8]">
        <i class="fas fa-plus mr-2"></i> Add row
    </button>

    <template data-promo-comparison-row-proto>
        <tr class="border-b border-black/10 align-top" data-promo-table-row>
            <td class="px-2 py-2 align-top">
                <div class="flex flex-col gap-1">
                    <input type="text" name="blocks[__B__][rows][__R__][feature_label]" value=""
                        class="w-full rounded border border-black/10 px-2 py-1 text-xs text-[rgba(0,0,0,0.95)]">
                    <button type="button" data-promo-remove-table-row
                        class="text-xs text-red-700 hover:underline self-start">Remove row</button>
                </div>
            </td>
            @for($ci = 0; $ci < $colCount; $ci++)
                <td class="px-2 py-2">
                    <select name="blocks[__B__][rows][__R__][cells][{{ $ci }}][kind]" class="w-full rounded border border-black/10 px-1 py-1 text-xs mb-1 text-[rgba(0,0,0,0.95)]">
                        <option value="text" selected>Text</option>
                        <option value="check">Check</option>
                    </select>
                    <input type="text" name="blocks[__B__][rows][__R__][cells][{{ $ci }}][text]" value=""
                        class="w-full rounded border border-black/10 px-2 py-1 text-xs text-[rgba(0,0,0,0.95)] cell-text-input" placeholder="Value">
                    <label class="inline-flex items-center gap-1 text-xs text-[#615d59] mt-1">
                        <input type="checkbox" name="blocks[__B__][rows][__R__][cells][{{ $ci }}][checked]" value="1"
                            class="rounded border-black/20 cell-check-input">
                        Checked
                    </label>
                </td>
            @endfor
        </tr>
    </template>
</div>
