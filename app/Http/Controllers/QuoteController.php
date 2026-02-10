<?php

namespace App\Http\Controllers;

use App\Models\Quote;
use App\Models\QuoteDay;
use App\Models\QuoteItem;
use App\Models\Service;
use App\Models\Reservation;
use Illuminate\Http\Request;

class QuoteController extends Controller
{
    public function index(Request $request)
    {
        $query = Quote::with('user');

        if ($request->status) {
            $query->where('status', $request->status);
        }
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('client_name', 'like', "%{$request->search}%")
                  ->orWhere('reference', 'like', "%{$request->search}%")
                  ->orWhere('client_email', 'like', "%{$request->search}%");
            });
        }

        $quotes = $query->latest()->paginate(20);
        return view('quotes.index', compact('quotes'));
    }

    public function create()
    {
        return view('quotes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_name' => 'required|string|max:255',
            'client_email' => 'nullable|email',
            'client_phone' => 'nullable|string|max:50',
            'client_country' => 'nullable|string|max:100',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'adults' => 'integer|min:1',
            'children' => 'integer|min:0',
            'trip_style' => 'nullable|string',
            'client_notes' => 'nullable|string',
            'internal_notes' => 'nullable|string',
        ]);

        $validated['user_id'] = auth()->id();
        $validated['reference'] = Quote::generateReference();
        $validated['status'] = 'draft';

        $quote = Quote::create($validated);

        // Auto-generate days if dates are provided
        if ($quote->start_date && $quote->end_date) {
            $days = $quote->start_date->diffInDays($quote->end_date) + 1;
            for ($i = 1; $i <= $days; $i++) {
                QuoteDay::create([
                    'quote_id' => $quote->id,
                    'day_number' => $i,
                    'date' => $quote->start_date->copy()->addDays($i - 1),
                    'title' => "Day $i",
                    'sort_order' => $i,
                ]);
            }
        }

        return redirect()->route('quotes.show', $quote)->with('success', 'Quote created successfully.');
    }

    public function show(Quote $quote)
    {
        $quote->load(['days.items.service', 'days.items.provider', 'user', 'reservation']);
        $services = Service::with('provider')->where('is_active', true)->orderBy('type')->orderBy('name')->get();
        $serviceCatalog = $services->map(function ($s) {
            return [
                'id' => $s->id,
                'name' => $s->name,
                'type' => $s->type,
                'cost_price' => $s->cost_price,
                'sell_price' => $s->sell_price,
                'provider' => $s->provider ? $s->provider->name : null,
            ];
        })->values();
        return view('quotes.show', compact('quote', 'services', 'serviceCatalog'));
    }

    public function edit(Quote $quote)
    {
        return view('quotes.edit', compact('quote'));
    }

    public function update(Request $request, Quote $quote)
    {
        $validated = $request->validate([
            'client_name' => 'required|string|max:255',
            'client_email' => 'nullable|email',
            'client_phone' => 'nullable|string|max:50',
            'client_country' => 'nullable|string|max:100',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'adults' => 'integer|min:1',
            'children' => 'integer|min:0',
            'trip_style' => 'nullable|string',
            'client_notes' => 'nullable|string',
            'internal_notes' => 'nullable|string',
        ]);

        $quote->update($validated);
        return redirect()->route('quotes.show', $quote)->with('success', 'Quote updated.');
    }

    public function destroy(Quote $quote)
    {
        $quote->delete();
        return redirect()->route('quotes.index')->with('success', 'Quote deleted.');
    }

    public function addDay(Request $request, Quote $quote)
    {
        $maxDay = $quote->days()->max('day_number') ?? 0;
        $date = $quote->start_date ? $quote->start_date->copy()->addDays($maxDay) : null;

        QuoteDay::create([
            'quote_id' => $quote->id,
            'day_number' => $maxDay + 1,
            'date' => $date,
            'title' => $request->title ?? 'Day ' . ($maxDay + 1),
            'location' => $request->location,
            'description' => $request->description,
            'sort_order' => $maxDay + 1,
        ]);

        return redirect()->route('quotes.show', $quote)->with('success', 'Day added.');
    }

    public function addItem(Request $request, Quote $quote, QuoteDay $day)
    {
        $validated = $request->validate([
            'service_id' => 'nullable|exists:services,id',
            'name' => 'required|string|max:255',
            'type' => 'required|string',
            'time_slot' => 'nullable|string',
            'cost_price' => 'numeric|min:0',
            'sell_price' => 'numeric|min:0',
            'quantity' => 'integer|min:1',
            'notes' => 'nullable|string',
        ]);

        if ($validated['service_id'] ?? null) {
            $service = Service::with('provider')->find($validated['service_id']);
            $validated['provider_id'] = $service->provider_id;
            if (!isset($validated['cost_price']) || $validated['cost_price'] == 0) {
                $validated['cost_price'] = $service->cost_price;
            }
            if (!isset($validated['sell_price']) || $validated['sell_price'] == 0) {
                $validated['sell_price'] = $service->sell_price;
            }
        }

        $validated['quote_day_id'] = $day->id;
        $validated['sort_order'] = $day->items()->max('sort_order') + 1;

        QuoteItem::create($validated);
        $quote->recalculateTotals();

        return redirect()->route('quotes.show', $quote)->with('success', 'Item added.');
    }

    public function removeItem(Quote $quote, QuoteItem $item)
    {
        $item->delete();
        $quote->recalculateTotals();
        return redirect()->route('quotes.show', $quote)->with('success', 'Item removed.');
    }

    public function updateStatus(Request $request, Quote $quote)
    {
        $status = $request->validate(['status' => 'required|in:draft,sent,accepted,rejected,converted'])['status'];

        $quote->update([
            'status' => $status,
            'sent_at' => $status === 'sent' ? now() : $quote->sent_at,
            'accepted_at' => $status === 'accepted' ? now() : $quote->accepted_at,
        ]);

        return redirect()->route('quotes.show', $quote)->with('success', "Quote marked as {$status}.");
    }

    public function convertToReservation(Quote $quote)
    {
        if ($quote->reservation) {
            return redirect()->route('quotes.show', $quote)->with('error', 'Already has a reservation.');
        }

        $quote->update(['status' => 'converted']);

        Reservation::create([
            'quote_id' => $quote->id,
            'user_id' => auth()->id(),
            'reference' => Reservation::generateReference(),
            'status' => 'pending',
            'total_amount' => $quote->total_price,
            'balance_due' => $quote->total_price,
        ]);

        return redirect()->route('quotes.show', $quote)->with('success', 'Reservation created!');
    }

    public function itinerary(Quote $quote)
    {
        $quote->load(['days.items.service', 'days.items.provider']);
        return view('itinerary.show', compact('quote'));
    }
}
