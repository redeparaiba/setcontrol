<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Equipment\StoreEquipmentRequest;
use App\Http\Requests\Equipment\UpdateEquipmentRequest;
use App\Http\Requests\Equipment\UpdateEquipmentStatusRequest;
use App\Enums\EquipmentStatus;
use App\Models\Category;
use App\Models\Equipment;
use App\Services\EquipmentService;
use Illuminate\Http\Request;

class EquipmentController extends Controller
{
    public function __construct(
        protected EquipmentService $equipmentService
    ) {}

    public function index(Request $request)
    {
        $equipments = Equipment::with('category')
            ->when($request->search, fn($q, $search) => $q->search($search))
            ->when($request->category, fn($q, $cat) => $q->byCategory($cat))
            ->when($request->status, fn($q, $status) => $q->byStatus($status))
            ->orderBy($request->sort ?? 'name', $request->direction ?? 'asc')
            ->paginate($request->per_page ?? 15)
            ->withQueryString();

        $categories = Category::active()->ordered()->get();

        return view('admin.equipments.index', compact('equipments', 'categories'));
    }

    public function create()
    {
        $categories = Category::active()->ordered()->get();
        return view('admin.equipments.create', compact('categories'));
    }

    public function store(StoreEquipmentRequest $request)
    {
        $equipment = $this->equipmentService->create($request->validated());

        return redirect()
            ->route('admin.equipments.show', $equipment)
            ->with('success', 'Equipamento cadastrado com sucesso.');
    }

    public function show(Equipment $equipment)
    {
        $equipment->load([
            'category',
            'kits',
            'reservations' => fn($q) => $q->with('user')->latest()->limit(10),
            'issueReports' => fn($q) => $q->with('user')->latest()->limit(10),
        ]);

        return view('admin.equipments.show', compact('equipment'));
    }

    public function edit(Equipment $equipment)
    {
        $categories = Category::active()->ordered()->get();
        return view('admin.equipments.edit', compact('equipment', 'categories'));
    }

    public function update(UpdateEquipmentRequest $request, Equipment $equipment)
    {
        $this->equipmentService->update($equipment, $request->validated());

        return redirect()
            ->route('admin.equipments.show', $equipment)
            ->with('success', 'Equipamento atualizado com sucesso.');
    }

    public function destroy(Equipment $equipment)
    {
        $this->authorize('delete', $equipment);
        $this->equipmentService->delete($equipment);

        return redirect()
            ->route('admin.equipments.index')
            ->with('success', 'Equipamento excluído com sucesso.');
    }

    public function updateStatus(UpdateEquipmentStatusRequest $request, Equipment $equipment)
    {
        $status = $request->validated('status');
        $this->equipmentService->updateStatus(
            $equipment,
            $status instanceof EquipmentStatus ? $status->value : (string) $status
        );

        return back()->with('success', 'Status atualizado com sucesso.');
    }
}
