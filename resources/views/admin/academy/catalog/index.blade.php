@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header"><strong>Trainingscatalogus</strong></div>
    <div class="card-body">

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        @can('academy_manage')
            <form method="POST" action="{{ route('admin.academy.catalog.store') }}" class="border rounded p-3 mb-4">
                @csrf
                <strong>+ Training toevoegen</strong>
                <div class="form-row mt-2 align-items-center">
                    <div class="col-md-4"><input class="form-control form-control-sm" type="text" name="name" placeholder="Naam" required></div>
                    <div class="col-md-2"><input class="form-control form-control-sm" type="text" name="cbr_code" placeholder="CBR-code"></div>
                    <div class="col-md-2">
                        <label class="mb-0"><input type="checkbox" name="is_code95" value="1" data-code95="toggle"> Code 95-module</label>
                    </div>
                    <div class="col-md-2"><input class="form-control form-control-sm" type="number" min="1" max="35" name="hours" placeholder="Standaarduren" data-code95="hours"></div>
                    <div class="col-md-2"><button class="btn btn-sm btn-primary" type="submit">Toevoegen</button></div>
                </div>
            </form>
        @endcan

        <div class="table-responsive">
            <table class="table table-sm table-bordered">
                <thead>
                    <tr><th>Naam</th><th>CBR-code</th><th>Code 95</th><th>Standaarduren</th><th></th></tr>
                </thead>
                <tbody>
                    @forelse($entries as $entry)
                        <tr class="{{ $entry->hidden_at ? 'text-muted' : '' }}">
                            @can('academy_manage')
                                <td>
                                    <input class="form-control form-control-sm" type="text" name="name" value="{{ $entry->name }}" form="catalog-{{ $entry->id }}" required>
                                </td>
                                <td><input class="form-control form-control-sm" type="text" name="cbr_code" value="{{ $entry->cbr_code }}" form="catalog-{{ $entry->id }}"></td>
                                <td class="text-center"><input type="checkbox" name="is_code95" value="1" form="catalog-{{ $entry->id }}" {{ $entry->is_code95 ? 'checked' : '' }}></td>
                                <td><input class="form-control form-control-sm" type="number" min="1" max="35" name="hours" value="{{ $entry->hours }}" form="catalog-{{ $entry->id }}"></td>
                                <td class="text-nowrap">
                                    <form id="catalog-{{ $entry->id }}" method="POST" action="{{ route('admin.academy.catalog.update', $entry->id) }}" class="d-inline">
                                        @csrf @method('PUT')
                                        <button class="btn btn-xs btn-outline-primary" type="submit">Opslaan</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.academy.catalog.toggle', $entry->id) }}" class="d-inline">
                                        @csrf
                                        <button class="btn btn-xs btn-outline-secondary" type="submit">{{ $entry->hidden_at ? 'Tonen' : 'Verbergen' }}</button>
                                    </form>
                                    @unless($entry->is_default)
                                        <form method="POST" action="{{ route('admin.academy.catalog.destroy', $entry->id) }}" class="d-inline" onsubmit="return confirm('Training uit de catalogus verwijderen?');">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-xs btn-outline-danger" type="submit">Verwijderen</button>
                                        </form>
                                    @endunless
                                </td>
                            @else
                                <td>{{ $entry->name }}</td>
                                <td>{{ $entry->cbr_code }}</td>
                                <td>{{ $entry->is_code95 ? 'ja' : 'nee' }}</td>
                                <td>{{ $entry->hours }}</td>
                                <td>{{ $entry->hidden_at ? 'verborgen' : '' }}</td>
                            @endcan
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-muted">Nog geen trainingen in de catalogus.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection

@section('scripts')
@parent
@include('admin.academy.partials.code95-script')
@endsection
