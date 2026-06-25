{{-- <!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        h2 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: center; }
        .totals { font-weight: bold; }
    </style>
</head>
<body>
    <h2>F & B Couriers Invoice</h2>

    <p><strong>Driver:</strong> {{ $driver->name }} (ID: {{ $driver->id }})</p>
    <p><strong>Phone:</strong> {{ $driver->phone }} | <strong>Email:</strong> {{ $driver->email }}</p>
    <p><strong>Period:</strong> {{ $from }} to {{ $to }}</p>

    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Normal Orders</th>
                <th>Special Orders</th>
                <th>Gross Total (£)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rides as $ride)
            <tr>
                <td>{{ $ride->date }}</td>
                <td>{{ $ride->normal_orders }}</td>
                <td>{{ $ride->special_orders }}</td>
                <td>{{ number_format($ride->gross_total, 2) }}</td>
            </tr>
            @endforeach
            <tr class="totals">
                <td>Total</td>
                <td>{{ $totalNormal }}</td>
                <td>{{ $totalSpecial }}</td>
                <td>£{{ number_format($totalGross, 2) }}</td>
            </tr>
        </tbody>
    </table>
</body>
</html> --}}

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        h2 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: center; }
        .totals { font-weight: bold; }
        .invoice-header { margin-bottom: 20px; }
        .invoice-to { margin-top: 10px; line-height: 1.5; }
        hr { border: none; border-top: 1px solid #000; margin: 15px 0; }
    </style>
</head>
<body>
    



    <h2>F & B Couriers Invoice</h2>

    <div class="invoice-header">
        <p><strong>Invoice No:</strong> {{ $invoiceNumber }}</p>
        <p><strong>Invoice Date:</strong> {{ $invoiceDate }}</p>

        <div class="invoice-to">
            <strong>Invoice From:</strong><br>
            F&B Couriers Ltd<br>
            148 Sneinton Dale<br>
            Nottingham NG2 4HJ<br>
            Tel: 07506277792<br>
            Email: farrakh_1988@outlook.com
        </div>
    </div>

    <hr>
    <p><strong>Invoice To:</strong><br></p>
    <p><strong>Driver:</strong> {{ $driver->name }} (ID: {{ $driver->id }})</p>
    <p><strong>Phone:</strong> {{ $driver->phone }} | <strong>Email:</strong> {{ $driver->email }}</p>
    <p><strong>Period:</strong> {{ $from }} to {{ $to }}</p>

    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Succesful Deliveries</th>
                <th>Successful Collections</th>
                <th>Gross Total (£)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rides as $ride)
            <tr>
                <td>{{ $ride->date }}</td>
                <td>{{ $ride->normal_orders }}</td>
                <td>{{ $ride->special_orders }}</td>
                <td>{{ number_format($ride->gross_total, 2) }}</td>
            </tr>
            @endforeach
            <tr class="totals">
                <td>Total</td>
                <td>{{ $totalNormal }}</td>
                <td>{{ $totalSpecial }}</td>
                <td>£{{ number_format($totalGross, 2) }}</td>
            </tr>
        </tbody>
    </table>
</body>
</html>
