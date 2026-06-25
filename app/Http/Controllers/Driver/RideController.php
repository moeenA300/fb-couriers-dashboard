<?php
namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Ride;
use App\Models\Rate;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class RideController extends Controller
{
    // Show Add Ride form
    public function create()
    {
        $driver = Auth::guard('driver')->user();
        $today = Carbon::today();
        $todayDate = $today->toDateString();
        $dayName = $today->format('l'); // Monday, Tuesday, etc.

        // prevent multiple rides per day
        $exists = Ride::where('driver_id', $driver->id)
                      ->whereDate('date', $todayDate)
                      ->exists();

        if ($exists) {
            return redirect()->route('driver.dashboard')
                             ->with('error', 'You have already submitted today\'s ride.');
        }

        // fetch current rates row
        $rate = Rate::latest()->first();

        // map DB column based on day
        $dayRateMap = [
            'Monday'    => $rate->monday_rate,
            'Tuesday'   => $rate->tuesday_rate,
            'Wednesday' => $rate->wednesday_rate,
            'Thursday'  => $rate->thursday_rate,
            'Friday'    => $rate->friday_rate,
            'Saturday'  => $rate->saturday_rate,
            'Sunday'    => $rate->sunday_rate,
        ];

        $normalRate = $dayRateMap[$dayName] ?? 0;
        $specialRate = $rate->special_rate ?? 0;

        return view('driver.rides.create', [
            'date' => $todayDate,
            'day' => $dayName,
            'normal_rate' => (float)$normalRate,
            'special_rate' => (float)$specialRate,
        ]);
    }

    // Store ride
    // public function store(Request $request)
    // {
    //     $driver = Auth::guard('driver')->user();
    //     $today = Carbon::today();
    //     $todayDate = $today->toDateString();
    //     $dayName = $today->format('l');

    //     if (Ride::where('driver_id', $driver->id)->whereDate('date', $todayDate)->exists()) {
    //         return redirect()->route('driver.dashboard')
    //                          ->with('error', 'You have already submitted today\'s ride.');
    //     }

    //     $request->validate([
    //         'normal_orders'  => 'required|integer|min:0',
    //         'special_orders' => 'required|integer|min:0',
    //         'image'          => 'nullable|image|mimes:jpeg,png,jpg|max:4096',
    //     ]);

    //     $rate = Rate::latest()->first();

    //     $dayRateMap = [
    //         'Monday'    => $rate->monday_rate,
    //         'Tuesday'   => $rate->tuesday_rate,
    //         'Wednesday' => $rate->wednesday_rate,
    //         'Thursday'  => $rate->thursday_rate,
    //         'Friday'    => $rate->friday_rate,
    //         'Saturday'  => $rate->saturday_rate,
    //         'Sunday'    => $rate->sunday_rate,
    //     ];

    //     $expectedNormalRate = $dayRateMap[$dayName] ?? 0;
    //     $expectedSpecialRate = $rate->special_rate ?? 0;

    //     $normalOrders = (int)$request->normal_orders;
    //     $specialOrders = (int)$request->special_orders;

    //     $normalTotal = round($normalOrders * $expectedNormalRate, 2);
    //     $specialTotal = round($specialOrders * $expectedSpecialRate, 2);
    //     $grossTotal = round($normalTotal + $specialTotal, 2);

    //     $imagePath = null;
    //     if ($request->hasFile('image')) {
    //         $imagePath = $request->file('image')->store('rides', 'public');
    //     }

    //     Ride::create([
    //         'driver_id'      => $driver->id,
    //         'date'           => $todayDate,
    //         'day'            => $dayName,
    //         'normal_orders'  => $normalOrders,
    //         'normal_rate'    => $expectedNormalRate,
    //         'normal_total'   => $normalTotal,
    //         'special_orders' => $specialOrders,
    //         'special_rate'   => $expectedSpecialRate,
    //         'special_total'  => $specialTotal,
    //         'gross_total'    => $grossTotal,
    //         'image_path'     => $imagePath,
    //     ]);

    //     return redirect()->route('driver.dashboard')->with('success', 'Ride added successfully!');
    // }

    // Store ride
public function store(Request $request)
{
    $driver = Auth::guard('driver')->user();
    $today = Carbon::today();
    $todayDate = $today->toDateString();
    $dayName = $today->format('l');

    if (Ride::where('driver_id', $driver->id)->whereDate('date', $todayDate)->exists()) {
        return redirect()->route('driver.dashboard')
                         ->with('error', 'You have already submitted today\'s ride.');
    }

    $request->validate([
        'normal_orders'  => 'required|integer|min:0',
        'special_orders' => 'required|integer|min:0',
        'image'          => 'nullable|image|mimes:jpeg,png,jpg|max:4096',
    ]);

    $rate = Rate::latest()->first();

    // Normal rate fetched as per current day
    $dayRateMap = [
        'Monday'    => $rate->monday_rate,
        'Tuesday'   => $rate->tuesday_rate,
        'Wednesday' => $rate->wednesday_rate,
        'Thursday'  => $rate->thursday_rate,
        'Friday'    => $rate->friday_rate,
        'Saturday'  => $rate->saturday_rate,
        'Sunday'    => $rate->sunday_rate,
    ];

    $normalRate = $dayRateMap[$dayName] ?? 0;

    // both use the same normal rate now
    $specialRate = $normalRate;

    $normalOrders = (int)$request->normal_orders;
    $specialOrders = (int)$request->special_orders;

    $normalTotal = round($normalOrders * $normalRate, 2);
    $specialTotal = round($specialOrders * $normalRate, 2); // <-- same normal rate
    $grossTotal = round($normalTotal + $specialTotal, 2);

    $imagePath = null;
    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('rides', 'public');
    }

    Ride::create([
        'driver_id'      => $driver->id,
        'date'           => $todayDate,
        'day'            => $dayName,
        'normal_orders'  => $normalOrders,
        'normal_rate'    => $normalRate,
        'normal_total'   => $normalTotal,
        'special_orders' => $specialOrders,
        'special_rate'   => $specialRate,
        'special_total'  => $specialTotal,
        'gross_total'    => $grossTotal,
        'image_path'     => $imagePath,
    ]);

    return redirect()->route('driver.dashboard')->with('success', 'Ride added successfully!');
}

}
