<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Fleet monitoring</title>
    <meta http-equiv="refresh" content="30">
    <style>
        body { font-family: system-ui, sans-serif; margin: 2rem; color: #1f2937; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border-bottom: 1px solid #e5e7eb; padding: .5rem .75rem; text-align: left; vertical-align: top; }
        th { background: #f9fafb; }
        .badge { padding: .1rem .5rem; border-radius: 999px; font-size: .8rem; background: #e5e7eb; }
        .available { background: #d1fae5; } .maintenance { background: #fef3c7; } .offline { background: #fee2e2; }
    </style>
</head>
<body>
<h1>Fleet monitoring</h1>
<table>
    <thead><tr><th>Vehicle</th><th>Driver</th><th>Capacity</th><th>Status</th><th>Active orders</th></tr></thead>
    <tbody>
    @forelse ($fleet as $vehicle)
        <tr>
            <td>{{ $vehicle->plate_number }}</td>
            <td>{{ $vehicle->driver_name }}</td>
            <td>{{ number_format($vehicle->capacity_kg) }} kg</td>
            <td><span class="badge {{ $vehicle->status->value }}">{{ $vehicle->status->value }}</span></td>
            <td>
                @forelse ($vehicle->activeOrders as $order)
                    <div>
                        {{ $order->number }} · {{ $order->type->value }} · {{ $order->weight_kg }} kg ·
                        {{ $order->scheduled_from->format('d.m H:i') }}–{{ $order->scheduled_to->format('H:i') }}
                        <span class="badge">{{ $order->status->value }}</span>
                    </div>
                @empty
                    <em>idle</em>
                @endforelse
            </td>
        </tr>
    @empty
        <tr><td colspan="5">No vehicles registered.</td></tr>
    @endforelse
    </tbody>
</table>
</body>
</html>
