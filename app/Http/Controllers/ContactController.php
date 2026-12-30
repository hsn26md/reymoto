<?php

namespace App\Http\Controllers;

use App\Models\ContactTicket;
use App\Models\Motorcycle;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'motorcycle_id' => ['nullable', 'exists:motorcycles,id'],
            'name' => ['nullable', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:30'],
            'message' => ['nullable', 'string', 'max:500'],
        ]);

        $code = 'RYM-' . rand(10000, 99999);
        while (ContactTicket::where('ticket_code', $code)->exists()) {
            $code = 'RYM-' . rand(10000, 99999);
        }

        $ticket = ContactTicket::create([
            'ticket_code' => $code,
            'motorcycle_id' => $validated['motorcycle_id'] ?? null,
            'name' => $validated['name'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'message' => $validated['message'] ?? null,
            'status' => 'terkirim',
        ]);

        return redirect()->route('contact.show', $ticket->ticket_code);
    }

    public function show(string $ticketCode)
    {
        $ticket = ContactTicket::with('motorcycle')->where('ticket_code', $ticketCode)->firstOrFail();

        return view('pages.contact-sent', compact('ticket'));
    }

    public function index()
    {
        $code = 'RYM-' . rand(10000, 99999);
        $ticket = ContactTicket::create([
            'ticket_code' => $code,
            'status' => 'terkirim',
        ]);

        return view('pages.contact-sent', compact('ticket'));
    }
}
