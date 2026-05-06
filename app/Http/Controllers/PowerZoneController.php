<?php

namespace App\Http\Controllers;

use App\Models\PowerZone;
use Illuminate\Http\Request;

class PowerZoneController extends Controller
{
    public function index() {
        $zones = PowerZone::all();
        return view('power.index', compact('zones'));
    }

    public function create() {
        return view('power.create');
    }

    public function store(Request $request) {
        $request->validate([
            'name'        => 'required',
            'location'    => 'required',
            'capacity_kw' => 'required|numeric',
            'status'      => 'required|in:active,inactive,maintenance',
        ]);
        PowerZone::create($request->all());
        return redirect()->route('power.index')->with('success', 'Power Zone added.');
    }

    public function edit(PowerZone $power) {
        return view('power.edit', compact('power'));
    }

    public function update(Request $request, PowerZone $power) {
        $request->validate([
            'name'        => 'required',
            'location'    => 'required',
            'capacity_kw' => 'required|numeric',
            'status'      => 'required|in:active,inactive,maintenance',
        ]);
        $power->update($request->all());
        return redirect()->route('power.index')->with('success', 'Power Zone updated.');
    }

    public function destroy(PowerZone $power) {
        $power->delete();
        return redirect()->route('power.index')->with('success', 'Power Zone deleted.');
    }
}
