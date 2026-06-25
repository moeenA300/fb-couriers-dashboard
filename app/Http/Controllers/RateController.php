<?php

namespace App\Http\Controllers;

use App\Models\Rate;
use Illuminate\Http\Request;

class RateController extends Controller
{
    public function index()
    {
        // Always fetch first (and only) rate
        $rate = Rate::first();

        // If no row exists, create default one
        if (!$rate) {
            $rate = Rate::create([
                'monday_rate'    => 0.80,
                'tuesday_rate'   => 0.80,
                'wednesday_rate' => 0.80,
                'thursday_rate'  => 0.80,
                'friday_rate'    => 0.80,
                'saturday_rate'  => 0.90,
                'sunday_rate'    => 1.10,
                'special_rate'   => 1.20,
            ]);
        }

        return view('admin.rates.index', compact('rate'));
    }

    public function update(Request $request, Rate $rate)
    {
        $request->validate([
            'monday_rate'    => 'required|numeric|min:0',
            'tuesday_rate'   => 'required|numeric|min:0',
            'wednesday_rate' => 'required|numeric|min:0',
            'thursday_rate'  => 'required|numeric|min:0',
            'friday_rate'    => 'required|numeric|min:0',
            'saturday_rate'  => 'required|numeric|min:0',
            'sunday_rate'    => 'required|numeric|min:0',
            'special_rate'   => 'required|numeric|min:0',
        ]);

        $rate->update($request->all());

        return redirect()->route('admin.rates.index')->with('success', 'Rates updated successfully.');
    }
}
