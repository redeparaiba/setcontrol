<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Kit;
use Illuminate\Http\Request;

class KitController extends Controller
{
    public function index(Request $request)
    {
        $kits = Kit::with('equipments')
            ->when($request->search, fn($q, $search) => 
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('color', 'like', "%{$search}%")
            )
            ->when($request->status, fn($q, $status) => $q->byStatus($status))
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('user.kits.index', compact('kits'));
    }

    public function show(Kit $kit)
    {
        $kit->load([
            'equipments.category',
            'reservations' => fn($q) => $q->with('user')->latest()->limit(10),
            'issueReports' => fn($q) => $q->open()->latest()->limit(5),
        ]);

        return view('user.kits.show', compact('kit'));
    }
}
