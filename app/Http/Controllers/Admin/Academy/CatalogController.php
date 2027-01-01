<?php

namespace App\Http\Controllers\Admin\Academy;

use App\Http\Controllers\Controller;
use App\Models\AcademyCatalogTraining;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CatalogController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('academy_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $entries = AcademyCatalogTraining::orderByRaw('hidden_at IS NOT NULL')->orderBy('name')->get();

        return view('admin.academy.catalog.index', compact('entries'));
    }

    public function store(Request $request)
    {
        abort_if(Gate::denies('academy_manage'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        AcademyCatalogTraining::create($this->validated($request));

        return back()->with('message', 'Training toegevoegd.');
    }

    public function update(Request $request, AcademyCatalogTraining $training)
    {
        abort_if(Gate::denies('academy_manage'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $training->update($this->validated($request));

        return back()->with('message', 'Training opgeslagen.');
    }

    public function toggleHidden(AcademyCatalogTraining $training)
    {
        abort_if(Gate::denies('academy_manage'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $training->update(['hidden_at' => $training->hidden_at ? null : now()]);

        return back();
    }

    public function destroy(AcademyCatalogTraining $training)
    {
        abort_if(Gate::denies('academy_manage'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        abort_if($training->is_default, Response::HTTP_FORBIDDEN, 'Een standaardtraining kun je verbergen, niet verwijderen.');

        $training->delete();

        return back()->with('message', 'Training verwijderd.');
    }

    protected function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'cbr_code' => 'nullable|string|max:50',
            'is_code95' => 'nullable|boolean',
            'hours' => 'nullable|required_if:is_code95,1|integer|min:1|max:35',
        ]);

        $data['is_code95'] = $request->boolean('is_code95');
        $data['hours'] = $data['is_code95'] ? $data['hours'] : null;

        return $data;
    }
}
