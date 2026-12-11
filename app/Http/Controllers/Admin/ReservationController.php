<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Reservation\CheckoutReservationRequest;
use App\Http\Requests\Reservation\CheckinReservationRequest;
use App\Http\Requests\Reservation\UpdateReservationRequest;
use App\Http\Requests\Reservation\CancelReservationRequest;
use App\Http\Requests\Reservation\StoreReservationRequest;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use App\Services\ReservationService;
use Illuminate\Http\Request;
use App\Models\Reservation;
use App\Models\Equipment;
use App\Models\Sector;
use App\Models\User;
use App\Models\Kit;

class ReservationController extends Controller
{
    public function __construct(
        protected ReservationService $reservationService
    ) {}

    public function index(Request $request)
    {
        $reservations = Reservation::with([
                'user',
                'reservable' => fn (MorphTo $m) => $m->morphWith([
                    Kit::class => ['equipments'],
                ]),
            ])
            ->when($request->search, fn($q, $search) => 
                $q->whereHas('user', fn($q2) => $q2->where('name', 'like', "%{$search}%"))
                  ->orWhere('department', 'like', "%{$search}%")
                  ->orWhere('id', '=', (int) $search)
            )
            ->when($request->status, fn($q, $status) => $q->byStatus($status))
            ->when($request->date, fn($q, $date) => $q->whereDate('start_date', $date))
            ->when($request->type, fn($q, $type) => $q->where('reservable_type', $type))
            ->orderBy($request->sort ?? 'id', $request->direction ?? 'desc')
            ->paginate($request->per_page ?? 15)
            ->withQueryString();

        return view('admin.reservations.index', compact('reservations'));
    }

    public function create()
    {
        $users = User::active()
            ->whereNot('role_id', 1)
            ->orderBy('name')
            ->get();
        $kits = Kit::available()->orderBy('name')->get();
        $equipments = Equipment::available()->with('category')->orderBy('name')->get();
        $sectors = Sector::where('is_active', true)->orderBy('name')->get();

        return view('admin.reservations.create', compact('users', 'kits', 'equipments', 'sectors'));
    }

    public function store(StoreReservationRequest $request)
    {
        $reservation = $this->reservationService->create($request->validated());

        return redirect()
            ->route('admin.reservations.show', $reservation)
            ->with('success', 'Reserva criada com sucesso.');
    }

    public function show(Reservation $reservation)
    {
        $reservation->load([
            'user',
            'reservable' => fn (MorphTo $m) => $m->morphWith([
                Kit::class => ['equipments'],
            ]),
            'items.equipment',
            'cancelledByUser',
        ]);

        return view('admin.reservations.show', compact('reservation'));
    }

    public function edit(Reservation $reservation)
    {
        $this->authorize('update', $reservation);

        $reservation->load([
            'reservable' => fn (MorphTo $m) => $m->morphWith([
                Kit::class => ['equipments'],
            ]),
            'items.equipment',
        ]);
        $kits = Kit::orderBy('name')->get();
        $equipments = Equipment::with('category')->orderBy('name')->get();

        return view('admin.reservations.edit', compact('reservation', 'kits', 'equipments'));
    }

    public function update(UpdateReservationRequest $request, Reservation $reservation)
    {
        $this->reservationService->update($reservation, $request->validated());

        return redirect()
            ->route('admin.reservations.show', $reservation)
            ->with('success', 'Reserva atualizada com sucesso.');
    }

    public function destroy(Reservation $reservation)
    {
        $this->authorize('delete', $reservation);

        $activeStatuses = [
            \App\Enums\ReservationStatus::Pending,
            \App\Enums\ReservationStatus::Confirmed,
            \App\Enums\ReservationStatus::InUse,
        ];

        $reservation->load(['reservable', 'items.equipment']);
        $reservable = $reservation->reservable;

        // Se for uma reserva ativa de equipamentos, devolve a quantidade ao estoque
        if (in_array($reservation->status, $activeStatuses) && $reservable instanceof Equipment) {
            foreach ($reservation->items as $item) {
                $equipment = $item->equipment;
                if ($equipment && !$equipment->status->isAdminLocked()) {
                    $equipment->increment('quantity', $item->quantity);
                }
            }
        }

        $reservation->delete();

        if ($reservable) {
            $this->reservationService->syncReservableStatusFromActiveReservations($reservable);
        }

        return redirect()
            ->route('admin.reservations.index')
            ->with('success', 'Reserva excluída com sucesso.');
    }

    public function confirm(Reservation $reservation)
    {
        $this->authorize('confirm', $reservation);
        $this->reservationService->confirm($reservation);

        return back()->with('success', 'Reserva confirmada com sucesso.');
    }

    public function cancel(CancelReservationRequest $request, Reservation $reservation)
    {
        $this->reservationService->cancel(
            $reservation,
            $request->validated('cancellation_reason')
        );

        return back()->with('success', 'Reserva cancelada com sucesso.');
    }

    public function checkout(CheckoutReservationRequest $request, Reservation $reservation)
    {
        $data = $request->validated();
        $this->reservationService->checkout(
            $reservation,
            $data['items_data'] ?? []
        );

        return back()->with('success', 'Retirada registrada com sucesso.');
    }

    public function checkin(CheckinReservationRequest $request, Reservation $reservation)
    {
        $data = $request->validated();
        $this->reservationService->checkin(
            $reservation,
            $data['items_data'] ?? [],
            $data['notes'] ?? null
        );

        return back()->with('success', 'Devolução registrada com sucesso.');
    }
}
