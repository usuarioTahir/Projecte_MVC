<?php

namespace App\Http\Controllers;

use App\Models\Jugador;
use App\Models\Equip;
use Illuminate\Http\Request;

class JugadorController extends Controller
{
    public function index()
    {
        $jugadors = Jugador::where('user_id', auth()->id())
                           ->with('equip')
                           ->get();
        return view('jugadors.index', compact('jugadors'));
    }

    public function create()
    {
        $equips = Equip::all();
        return view('jugadors.create', compact('equips'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom'       => 'required|min:2|max:100',
            'posicio'   => 'required|max:50',
            'edat'      => 'required|integer|min:15|max:45',
            'valoracio' => 'required|numeric|min:0|max:10',
            'equip_id'  => 'required|exists:equips,id',
        ]);

        Jugador::create([
            'user_id'   => auth()->id(),
            'equip_id'  => $request->equip_id,
            'nom'       => $request->nom,
            'posicio'   => $request->posicio,
            'edat'      => $request->edat,
            'valoracio' => $request->valoracio,
        ]);

        return redirect()->route('jugadors.index')
                         ->with('success', 'Jugador creat correctament!');
    }

    public function show(Jugador $jugador)
    {
        $this->authorizeJugador($jugador);
        return view('jugadors.show', compact('jugador'));
    }

    public function edit(Jugador $jugador)
    {
        $this->authorizeJugador($jugador);
        $equips = Equip::all();
        return view('jugadors.edit', compact('jugador', 'equips'));
    }

    public function update(Request $request, Jugador $jugador)
    {
        $this->authorizeJugador($jugador);

        $request->validate([
            'nom'       => 'required|min:2|max:100',
            'posicio'   => 'required|max:50',
            'edat'      => 'required|integer|min:15|max:45',
            'valoracio' => 'required|numeric|min:0|max:10',
            'equip_id'  => 'required|exists:equips,id',
        ]);

        $jugador->update($request->all());

        return redirect()->route('jugadors.index')
                         ->with('success', 'Jugador actualitzat correctament!');
    }

    public function destroy(Jugador $jugador)
    {
        $this->authorizeJugador($jugador);
        $jugador->delete();

        return redirect()->route('jugadors.index')
                         ->with('success', 'Jugador eliminat correctament!');
    }

    private function authorizeJugador(Jugador $jugador)
    {
        if ($jugador->user_id !== auth()->id()) {
            abort(403);
        }
    }
}