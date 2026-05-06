<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\Farmer;
use Illuminate\Http\Request;

class BillController extends Controller
{
    public function index(Request $request)
    {
        $query = Bill::with('farmer');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('month')) {
            $query->where('billing_month', $request->month);
        }

        $bills      = $query->get();
        $filterStatus = $request->status;
        $filterMonth  = $request->month;

        return view('bills.index', compact('bills', 'filterStatus', 'filterMonth'));
    }

    public function create()
    {
        $farmers = Farmer::all();
        return view('bills.create', compact('farmers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'farmer_id'      => 'required',
            'units_consumed' => 'required|numeric',
            'amount'         => 'required|numeric',
            'billing_month'  => 'required',
            'status'         => 'required|in:paid,unpaid',
        ]);
        Bill::create($request->all());
        return redirect()->route('bills.index')->with('success', 'Bill created.');
    }

    public function edit(Bill $bill)
    {
        $farmers = Farmer::all();
        return view('bills.edit', compact('bill', 'farmers'));
    }

    public function update(Request $request, Bill $bill)
    {
        $request->validate([
            'farmer_id'      => 'required',
            'units_consumed' => 'required|numeric',
            'amount'         => 'required|numeric',
            'billing_month'  => 'required',
            'status'         => 'required|in:paid,unpaid',
        ]);
        $bill->update($request->all());
        return redirect()->route('bills.index')->with('success', 'Bill updated.');
    }

    public function destroy(Bill $bill)
    {
        $bill->delete();
        return redirect()->route('bills.index')->with('success', 'Bill deleted.');
    }

    public function exportPdf(Bill $bill)
    {
        $bill->load('farmer');
        return view('bills.pdf', compact('bill'));
    }
}
