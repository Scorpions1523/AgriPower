<?php

namespace App\Http\Controllers;

use App\Models\Connection;
use App\Models\Farmer;
use App\Models\PowerZone;
use Illuminate\Http\Request;

class ConnectionController extends Controller
{
    public function index() {
        $connections = Connection::with(['farmer', 'powerZone'])->get();
        return view('connections.index', compact('connections'));
    }

    public function create() {
        $farmers = Farmer::all();
        $zones   = PowerZone::where('status', 'active')->get();
        return view('connections.create', compact('farmers', 'zones'));
    }

    public function store(Request $request) {
        $request->validate([
            'farmer_id'      => 'required|exists:farmers,id',
            'power_zone_id'  => 'required|exists:power_zones,id',
            'allocated_kw'   => 'required|numeric',
            'status'         => 'required|in:active,disconnected,pending',
            'connected_date' => 'required|date',
        ]);
        Connection::create($request->all());
        return redirect()->route('connections.index')->with('success', 'Connection added.');
    }

    public function edit(Connection $connection) {
        $farmers = Farmer::all();
        $zones   = PowerZone::where('status', 'active')->get();
        return view('connections.edit', compact('connection', 'farmers', 'zones'));
    }

    public function update(Request $request, Connection $connection) {
        $request->validate([
            'farmer_id'      => 'required|exists:farmers,id',
            'power_zone_id'  => 'required|exists:power_zones,id',
            'allocated_kw'   => 'required|numeric',
            'status'         => 'required|in:active,disconnected,pending',
            'connected_date' => 'required|date',
        ]);
        $connection->update($request->all());
        return redirect()->route('connections.index')->with('success', 'Connection updated.');
    }

    public function destroy(Connection $connection) {
        $connection->delete();
        return redirect()->route('connections.index')->with('success', 'Connection deleted.');
    }
}
