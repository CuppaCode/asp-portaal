<datalist id="academy-catalog">
    @foreach($catalog as $entry)
        <option value="{{ $entry->name }}" data-code="{{ $entry->cbr_code }}" data-code95="{{ $entry->is_code95 ? 1 : 0 }}" data-hours="{{ $entry->hours }}"></option>
    @endforeach
</datalist>
