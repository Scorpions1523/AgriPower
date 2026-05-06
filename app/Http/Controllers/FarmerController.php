<?php

namespace App\Http\Controllers;

use App\Models\Farmer;
use App\Models\PowerZone;
use Illuminate\Http\Request;

class FarmerController extends Controller
{
    public function index(Request $request)
    {
        $query = Farmer::with('powerZone');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%$s%")
                  ->orWhere('phone', 'like', "%$s%")
                  ->orWhere('address', 'like', "%$s%");
            });
        }

        $farmers = $query->get();
        $search  = $request->search;
        return view('farmers.index', compact('farmers', 'search'));
    }

    public function create()
    {
        $zones = PowerZone::where('status', 'active')->get();
        return view('farmers.create', compact('zones'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'required',
            'phone'         => 'required|unique:farmers',
            'address'       => 'required',
            'power_zone_id' => 'required',
        ]);
        Farmer::create($request->all());
        return redirect()->route('farmers.index')->with('success', 'Farmer registered.');
    }

    public function edit(Farmer $farmer)
    {
        $zones = PowerZone::where('status', 'active')->get();
        return view('farmers.edit', compact('farmer', 'zones'));
    }

    public function update(Request $request, Farmer $farmer)
    {
        $request->validate([
            'name'          => 'required',
            'phone'         => 'required|unique:farmers,phone,' . $farmer->id,
            'address'       => 'required',
            'power_zone_id' => 'required',
        ]);
        $farmer->update($request->all());
        return redirect()->route('farmers.index')->with('success', 'Farmer updated.');
    }

    public function destroy(Farmer $farmer)
    {
        $farmer->delete();
        return redirect()->route('farmers.index')->with('success', 'Farmer deleted.');
    }
}
