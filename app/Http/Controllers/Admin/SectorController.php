<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Sector\StoreSectorRequest;
use App\Http\Requests\Sector\UpdateSectorRequest;
use App\Models\Sector;

class SectorController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Sector::class);

        $sectors = Sector::query()
            ->orderBy('name')
            ->get();

        return view('admin.sectors.index', compact('sectors'));
    }

    public function create()
    {
        $this->authorize('create', Sector::class);

        return view('admin.sectors.create');
    }

    public function store(StoreSectorRequest $request)
    {
        $this->authorize('create', Sector::class);

        Sector::create($request->validated());

        return redirect()
            ->route('admin.sectors.index')
            ->with('success', 'Setor criado com sucesso.');
    }

    public function edit(Sector $sector)
    {
        $this->authorize('update', $sector);

        return view('admin.sectors.edit', compact('sector'));
    }

    public function update(UpdateSectorRequest $request, Sector $sector)
    {
        $this->authorize('update', $sector);

        $sector->update($request->validated());

        return redirect()
            ->route('admin.sectors.index')
            ->with('success', 'Setor atualizado com sucesso.');
    }

    public function destroy(Sector $sector)
    {
        $this->authorize('delete', $sector);

        $sector->delete();

        return redirect()
            ->route('admin.sectors.index')
            ->with('success', 'Setor excluído com sucesso.');
    }
}
