<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Ride;
use App\Models\Driver;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class AdminRideController extends Controller
{
    // All rides (searchable)
    public function index(Request $request)
    {
        $query = Ride::with('driver');

        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function($q) use ($search) {
                $q->where('id', $search)
                  ->orWhere('date', 'like', "%{$search}%")
                  ->orWhere('day', 'like', "%{$search}%")
                  ->orWhere('normal_orders', $search)
                  ->orWhere('special_orders', $search);
            })
            ->orWhereHas('driver', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $rides = $query->orderBy('date','desc')->paginate(10)->appends($request->query());

        return view('admin.rides.index', compact('rides'));
    }

    // Today's rides
    public function today(Request $request)
    {
        $today = Carbon::today()->toDateString();
        $query = Ride::with('driver')->where('date', $today);

        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function($q) use ($search) {
                $q->where('id', $search)
                  ->orWhere('day', 'like', "%{$search}%")
                  ->orWhere('normal_orders', $search)
                  ->orWhere('special_orders', $search);
            })
            ->orWhereHas('driver', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $rides = $query->orderBy('date','desc')->paginate(10)->appends($request->query());

        return view('admin.rides.today', compact('rides'));
    }

    // Edit
    public function edit(Ride $ride)
    {
        $drivers = Driver::orderBy('name')->get();
        return view('admin.rides.edit', compact('ride','drivers'));
    }

    // Update (recompute totals server-side)
    public function update(Request $request, Ride $ride)
    {
        $request->validate([
            'driver_id' => 'required|exists:drivers,id',
            'date' => 'required|date',
            'day' => 'required|string|max:20',
            'normal_orders' => 'required|integer|min:0',
            'normal_rate' => 'required|numeric|min:0',
            'special_orders' => 'required|integer|min:0',
            'special_rate' => 'required|numeric|min:0',
            'image_path' => 'nullable|image|mimes:jpg,jpeg,png|max:4096',
        ]);

        // compute totals server-side to guarantee correctness
        $normalOrders = (int) $request->normal_orders;
        $normalRate = (float) $request->normal_rate;
        $specialOrders = (int) $request->special_orders;
        $specialRate = (float) $request->special_rate;

        $normalTotal = round($normalOrders * $normalRate, 2);
        $specialTotal = round($specialOrders * $specialRate, 2);
        $grossTotal = round($normalTotal + $specialTotal, 2);

        $data = [
            'driver_id' => $request->driver_id,
            'date' => $request->date,
            'day' => $request->day,
            'normal_orders' => $normalOrders,
            'normal_rate' => $normalRate,
            'normal_total' => $normalTotal,
            'special_orders' => $specialOrders,
            'special_rate' => $specialRate,
            'special_total' => $specialTotal,
            'gross_total' => $grossTotal,
        ];

        // handle image if uploaded
        if ($request->hasFile('image_path')) {
            // delete old file if exists
            if ($ride->image_path && Storage::disk('public')->exists($ride->image_path)) {
                Storage::disk('public')->delete($ride->image_path);
            }

            $path = $request->file('image_path')->store('rides', 'public');
            $data['image_path'] = $path;
        }

        $ride->update($data);

        // redirect back to where user came from (today or all)
        $from = $request->input('from', 'all');
        if ($from === 'today') {
            return redirect()->route('admin.rides.today')->with('success', 'Ride updated successfully.');
        }

        return redirect()->route('admin.rides.index')->with('success', 'Ride updated successfully.');
    }

    // Delete
    public function destroy(Ride $ride)
    {
        if ($ride->image_path && Storage::disk('public')->exists($ride->image_path)) {
            Storage::disk('public')->delete($ride->image_path);
        }
        $ride->delete();
        return redirect()->back()->with('success', 'Ride deleted successfully.');
    }
}
