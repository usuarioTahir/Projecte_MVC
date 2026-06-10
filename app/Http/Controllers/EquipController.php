<?php

namespace App\Http\Controllers;

use App\Models\Equip;
use Illuminate\Http\Request;

class EquipController extends Controller
{
    public function index()
    {
        $equips = Equip::withCount('jugadors')->get();
        return view('equips.index', compact('equips'));
    }

    public function create()
    {
        return view('equips.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom'   => 'required|min:2|max:100',
            'pais'  => 'required|max:50',
            'lliga' => 'required|max:100',
        ]);

        Equip::create($request->all());

        return redirect()->route('equips.index')
                         ->with('success', 'Equip creat correctament!');
    }

    public function edit(Equip $equip)
    {
        return view('equips.edit', compact('equip'));
    }

    public function update(Request $request, Equip $equip)
    {
        $request->validate([
            'nom'   => 'required|min:2|max:100',
            'pais'  => 'required|max:50',
            'lliga' => 'required|max:100',
        ]);

        $equip->update($request->all());

        return redirect()->route('equips.index')
                         ->with('success', 'Equip actualitzat correctament!');
    }

    public function destroy(Equip $equip)
    {
        $equip->delete();
        return redirect()->route('equips.index')
                         ->with('success', 'Equip eliminat correctament!');
    }
}