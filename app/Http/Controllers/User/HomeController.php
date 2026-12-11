<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Enums\ReservationStatus;
use App\Models\Equipment;
use App\Models\Kit;
use App\Models\Reservation;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->isGestor()) {
            return redirect()->route('gestor.dashboard');
        }

        if ($user->canAccessAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $myReservations = Reservation::with('reservable')
            ->where('user_id', $user->id)
            ->whereIn('status', [
                ReservationStatus::Pending,
                ReservationStatus::Confirmed,
                ReservationStatus::InUse,
            ])
            ->orderBy('start_date')
            ->limit(5)
            ->get();

        $availableKits = Kit::available()
            ->with('equipments')
            ->orderBy('name')
            ->limit(3)
            ->get();

        $availableEquipments = Equipment::available()
            ->with('category')
            ->orderBy('name')
            ->limit(12)
            ->get();

        return view('user.home', compact(
            'myReservations',
            'availableKits',
            'availableEquipments'
        ));
    }
}
