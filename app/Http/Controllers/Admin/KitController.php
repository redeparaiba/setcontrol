<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Enums\EquipmentStatus;
use App\Http\Requests\Kit\StoreKitRequest;
use App\Http\Requests\Kit\UpdateKitRequest;
use App\Http\Requests\Kit\UpdateKitStatusRequest;
use App\Models\Equipment;
use App\Models\Kit;
use App\Services\KitService;
use Illuminate\Http\Request;

class KitController extends Controller
{
    public function __construct(
        protected KitService $kitService
    ) {}

    public function index(Request $request)
    {
        $kits = Kit::with('equipments')
            ->when($request->search, fn($q, $search) => 
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('color', 'like', "%{$search}%")
            )
            ->when($request->status, fn($q, $status) => $q->byStatus($status))
            ->orderBy($request->sort ?? 'name', $request->direction ?? 'asc')
            ->paginate($request->per_page ?? 15)
            ->withQueryString();

        return view('admin.kits.index', compact('kits'));
    }

    public function create()
    {
        $equipments = Equipment::with('category')
            ->orderBy('name')
            ->get();

        return view('admin.kits.create', compact('equipments'));
    }

    public function store(StoreKitRequest $request)
    {
        $kit = $this->kitService->create($request->validated());

        return redirect()
            ->route('admin.kits.show', $kit)
            ->with('success', 'Kit cadastrado com sucesso.');
    }

    public function show(Kit $kit)
    {
        $kit->load([
            'equipments.category',
            'reservations' => fn($q) => $q->with('user')->latest()->limit(10),
            'issueReports' => fn($q) => $q->with('user')->latest()->limit(10),
        ]);

        return view('admin.kits.show', compact('kit'));
    }

    public function edit(Kit $kit)
    {
        $kit->load('equipments');
        $equipments = Equipment::with('category')
            ->orderBy('name')
            ->get();

        return view('admin.kits.edit', compact('kit', 'equipments'));
    }

    public function update(UpdateKitRequest $request, Kit $kit)
    {
        $this->kitService->update($kit, $request->validated());

        return redirect()
            ->route('admin.kits.show', $kit)
            ->with('success', 'Kit atualizado com sucesso.');
    }

    public function destroy(Kit $kit)
    {
        $this->authorize('delete', $kit);
        $this->kitService->delete($kit);

        return redirect()
            ->route('admin.kits.index')
            ->with('success', 'Kit excluído com sucesso.');
    }

    public function updateStatus(UpdateKitStatusRequest $request, Kit $kit)
    {
        $status = $request->validated('status');
        $this->kitService->updateStatus(
            $kit,
            $status instanceof EquipmentStatus ? $status->value : (string) $status
        );

        return back()->with('success', 'Status atualizado com sucesso.');
    }
}
