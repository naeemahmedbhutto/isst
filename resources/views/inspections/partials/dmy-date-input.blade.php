@php
    $rawVal = $value ?? '';
    $dmyVal = '';
    $ymdVal = '';
    $readableVal = '';
    if (!empty($rawVal)) {
        if (preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/', trim($rawVal), $m)) {
            $dmyVal = sprintf('%02d/%02d/%04d', (int) $m[1], (int) $m[2], (int) $m[3]);
            $ymdVal = sprintf('%04d-%02d-%02d', (int) $m[3], (int) $m[2], (int) $m[1]);
        } else {
            try {
                $parsed = \Carbon\Carbon::parse($rawVal);
                $dmyVal = $parsed->format('d/m/Y');
                $ymdVal = $parsed->format('Y-m-d');
            } catch (\Throwable $e) {
                $dmyVal = $rawVal;
            }
        }
        if (!empty($ymdVal)) {
            try {
                $readableVal = \Carbon\Carbon::parse($ymdVal)->format('d M Y');
            } catch (\Throwable $e) {
                $readableVal = '';
            }
        }
    }
@endphp
<div class="dmy-date-field" style="position: relative;">
    <div class="dmy-date-wrap" style="position: relative; display: flex; align-items: center;">
        <input type="text"
               id="{{ $id }}_display"
               class="dmy-date-display"
               data-target="{{ $id }}"
               data-preview="{{ $id }}_preview"
               value="{{ $dmyVal }}"
               placeholder="dd/mm/yyyy"
               maxlength="10"
               inputmode="numeric"
               autocomplete="off"
               {{ !empty($required) ? 'required' : '' }}
               style="padding-right: 40px; width: 100%;">
        <input type="hidden" id="{{ $id }}" name="{{ $id }}" value="{{ $ymdVal }}">
        <button type="button"
                class="dmy-calendar-btn"
                data-display="{{ $id }}_display"
                title="Select Date (DD/MM/YYYY)"
                style="position: absolute; right: 2px; top: 50%; transform: translateY(-50%); background: transparent; border: none; width: 34px; height: 34px; cursor: pointer; font-size: 16px; display: flex; align-items: center; justify-content: center; border-radius: 5px;">
            &#128197;
        </button>
    </div>
    <small id="{{ $id }}_preview" class="dmy-preview-text" style="display: block; margin-top: 3px; font-size: 11.5px; color: #0F766E; font-weight: 600;">
        @if($readableVal)
            Format: DD/MM/YYYY &bull; {{ $readableVal }}
        @endif
    </small>
</div>
