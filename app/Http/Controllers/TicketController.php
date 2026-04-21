<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tickets = Ticket::latest()->get();
        return view('tickets.index', compact('tickets'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tickets.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
        'title' => 'required|min:5',
        'description' => 'required',
    ]);
    Ticket::create($data);
    return redirect()->route('tickets.index')->with('success', 'Ticket Created!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Ticket $ticket) {
        $data = $request->validate([
            'title' => 'required|min:5',
            'description' => 'required',
            'status' => 'required'
        ]);
        $ticket->update($data);
        return redirect()->route('tickets.index')->with('success', 'Ticket Updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ticket $ticket) {
        $ticket->delete();
        return back()->with('success', 'Ticket Deleted!');
    }
}
