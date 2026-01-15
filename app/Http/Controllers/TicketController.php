<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function create()
    {
        return view('ticket.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nama_lab' => 'required',
            'no_pc' => 'required',
            'jenis_kerusakan' => 'required',
            'keterangan' => 'nullable',
        ]);

        Ticket::create([
            'nama' => $request->nama,
            'nama_lab' => $request->nama_lab,
            'no_pc' => $request->no_pc,
            'jenis_kerusakan' => $request->jenis_kerusakan,
            'keterangan' => $request->keterangan,
            'status' => 'Pending',
        ]);

        return redirect()->back()->with('success', 'Laporan berhasil dikirim');
    }
}
