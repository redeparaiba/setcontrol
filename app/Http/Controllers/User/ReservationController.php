<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\Reservation\CancelReservationRequest;
use App\Http\Requests\Reservation\StoreReservationRequest;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\Auth;
use App\Services\ReservationService;
use Illuminate\Http\Request;
use App\Models\Reservation;
use App\Models\Equipment;
use App\Models\Kit;

class ReservationController extends Controller
{
    public function __construct(
        protected ReservationService $reservationService
    ) {}

    public function index(Request $request)
    {
        $isGestor = Auth::user()->isGestor();

        $reservations = Reservation::with([
                'user',
                'reservable' => fn (MorphTo $m) => $m->morphWith([
                    Kit::class => ['equipments'],
                ]),
            ])
            ->when(! $isGestor, fn ($q) => $q->where('user_id', Auth::id()))
            ->when($request->status, fn($q, $status) => $q->byStatus($status))
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('user.reservations.index', compact('reservations'));
    }

    public function create(Request $request)
    {
        $type = $request->query('type');
        $itemId = $request->query('item');

        $selectedItem = null;
        if ($type === 'kit' && $itemId) {
            $selectedItem = Kit::find($itemId);
        } elseif ($type === 'equipment' && $itemId) {
            $selectedItem = Equipment::find($itemId);
        }

        $kits = Kit::available()->orderBy('name')->get();
        $equipments = Equipment::available()->with('category')->orderBy('name')->get();
        $sectors = \App\Models\Sector::where('is_active', true)->orderBy('name')->get();

        return view('user.reservations.create', compact('kits', 'equipments', 'selectedItem', 'type', 'sectors'));
    }

    public function store(StoreReservationRequest $request)
    {
        $reservation = $this->reservationService->create($request->validated());

        return redirect()
            ->route('user.reservations.show', $reservation)
            ->with('success', 'Reserva solicitada com sucesso. Aguarde a confirmação.');
    }

    public function show(Reservation $reservation)
    {
        $this->authorize('view', $reservation);

        $reservation->load([
            'user',
            'reservable' => fn (MorphTo $m) => $m->morphWith([
                Kit::class => ['equipments'],
            ]),
            'items.equipment',
        ]);

        return view('user.reservations.show', compact('reservation'));
    }

    public function cancel(CancelReservationRequest $request, Reservation $reservation)
    {
        $this->reservationService->cancel(
            $reservation,
            $request->validated('cancellation_reason')
        );

        return redirect()
            ->route('user.reservations.index')
            ->with('success', 'Reserva cancelada com sucesso.');
    }
}
