@php $naRow = $na->get($field); @endphp
<div class="form-check">
    <input class="form-check-input js-na" type="checkbox" name="na[]" value="{{ $field }}" id="na_{{ $field }}" data-target="{{ $field }}" {{ in_array($field, old('na', $na->keys()->all())) ? 'checked' : '' }}>
    <label class="form-check-label small text-muted" for="na_{{ $field }}">n.v.t.@if($naRow) ({{ $naRow->user?->name ?? 'onbekend' }}, {{ $naRow->created_at->format('d-m-Y H:i') }})@endif</label>
</div>
