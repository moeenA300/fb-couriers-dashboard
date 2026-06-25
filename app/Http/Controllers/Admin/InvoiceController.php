<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use App\Models\Ride;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;

class InvoiceController extends Controller
{
    // Show all drivers for invoice generation
    public function index()
    {
        $drivers = Driver::all();
        return view('admin.invoices.index', compact('drivers'));
    }

    // Generate invoice for a driver within date range
    public function generate(Request $request, Driver $driver)
    {
        $request->validate([
            'from' => 'required|date',
            'to'   => 'required|date|after_or_equal:from',
        ]);

        $from = $request->from;
        $to   = $request->to;

        // Fetch rides between dates for that driver
        $rides = Ride::where('driver_id', $driver->id)
            ->whereBetween('date', [$from, $to])
            ->orderBy('date', 'asc')
            ->get();

        // Initialize totals
        $totalNormal = 0;
        $totalSpecial = 0;
        $totalGross = 0;

        // Sum up totals from each ride properly
        foreach ($rides as $ride) {
            $totalNormal += $ride->normal_orders ?? 0;
            $totalSpecial += $ride->special_orders ?? 0;
            $totalGross += $ride->gross_total ?? 0;
        }

        // Generate unique invoice details
        $invoiceDate = now()->format('d/m/Y');
        $invoiceNumber = 'INV-' . date('Ymd') . '-' . strtoupper(Str::random(4));

        // Pass all data to the view
        $data = [
            'driver' => $driver,
            'rides' => $rides,
            'from' => $from,
            'to' => $to,
            'totalNormal' => $totalNormal,
            'totalSpecial' => $totalSpecial,
            'totalGross' => $totalGross,
            'invoiceDate' => $invoiceDate,
            'invoiceNumber' => $invoiceNumber,
        ];

        // Generate PDF
        $pdf = Pdf::loadView('admin.invoices.show', $data);

        return $pdf->stream('invoice_' . $driver->id . '.pdf');
    }
}
