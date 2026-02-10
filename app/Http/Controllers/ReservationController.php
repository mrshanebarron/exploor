<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index(Request $request)
    {
        $query = Reservation::with(['quote', 'user']);

        if ($request->status) {
            $query->where('status', $request->status);
        }
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('reference', 'like', "%{$request->search}%")
                  ->orWhereHas('quote', fn ($qq) => $qq->where('client_name', 'like', "%{$request->search}%"));
            });
        }

        $reservations = $query->latest()->paginate(20);
        return view('reservations.index', compact('reservations'));
    }

    public function show(Reservation $reservation)
    {
        $reservation->load(['quote.days.items.provider', 'user']);
        return view('reservations.show', compact('reservation'));
    }

    public function updateStatus(Request $request, Reservation $reservation)
    {
        $status = $request->validate(['status' => 'required|in:pending,confirmed,in_progress,completed,cancelled'])['status'];
        $reservation->update([
            'status' => $status,
            'confirmed_at' => $status === 'confirmed' ? now() : $reservation->confirmed_at,
        ]);
        return redirect()->route('reservations.show', $reservation)->with('success', "Reservation marked as {$status}.");
    }

    public function recordPayment(Request $request, Reservation $reservation)
    {
        $amount = $request->validate(['amount' => 'required|numeric|min:0.01'])['amount'];
        $reservation->update([
            'amount_paid' => $reservation->amount_paid + $amount,
            'balance_due' => max(0, $reservation->total_amount - ($reservation->amount_paid + $amount)),
        ]);
        return redirect()->route('reservations.show', $reservation)->with('success', "Payment of \${$amount} recorded.");
    }
}
