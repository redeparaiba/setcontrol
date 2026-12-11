<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Equipment;
use Illuminate\Http\Request;

class EquipmentController extends Controller
{
    public function index(Request $request)
    {
        $equipments = Equipment::with('category')
            ->when($request->search, fn($q, $search) => $q->search($search))
            ->when($request->category, fn($q, $cat) => $q->byCategory($cat))
            ->when($request->status, fn($q, $status) => $q->byStatus($status))
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        $categories = Category::active()->ordered()->get();

        return view('user.equipments.index', compact('equipments', 'categories'));
    }

    public function show(Equipment $equipment)
    {
        $equipment->load([
            'category',
            'reservations' => fn($q) => $q->with('user')->latest()->limit(10),
            'issueReports' => fn($q) => $q->open()->latest()->limit(5),
        ]);

        return view('user.equipments.show', compact('equipment'));
    }
}
