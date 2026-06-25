<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use Illuminate\Http\Request;

class DriverController extends Controller
{
    public function pending()
    {
        $drivers = Driver::where('status', 'pending')->get();
        return view('admin.drivers.pending', compact('drivers'));
    }

    public function accept(Driver $driver)
    {
        $driver->update(['status' => 'accepted']);
        return back()->with('success', 'Driver accepted successfully.');
    }

    public function reject(Driver $driver)
    {
        $driver->delete();
        return back()->with('success', 'Driver rejected successfully.');
    }
}
