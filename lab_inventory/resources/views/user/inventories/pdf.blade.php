
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">

    <title>Inventory Report</title>

    <style>
        body {
            font-family: sans-serif;
            font-size: 11px;
            color: #333;
        }

        h2 {
            text-align: center;
            margin-bottom: 5px;
        }

        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 7px;
            text-align: left;
        }

        th {
            background-color: #e9ecef;
        }

        tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        .footer {
            margin-top: 20px;
            font-size: 10px;
            color: #666;
        }
    </style>
</head>

<body>

    <h2>Laboratory Inventory Report</h2>

    <p class="subtitle">
        Sistem Inventaris Laboratorium Komputer PTIK UNS
        <br>
        Generated: {{ now()->format('d F Y H:i') }}
    </p>

    <table>
        <thead>
            <tr>
                <th>Code</th>
                <th>Equipment Name</th>
                <th>Category</th>
                <th>Location</th>
                <th>Total</th>
                <th>Available</th>
                <th>Condition</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($inventories as $inventory)
                <tr>
                    <td>{{ $inventory->code }}</td>
                    <td>{{ $inventory->name }}</td>
                    <td>{{ $inventory->category->name ?? '-' }}</td>
                    <td>{{ $inventory->location->name ?? '-' }}</td>
                    <td>{{ $inventory->total_quantity }}</td>
                    <td>{{ $inventory->available_quantity }}</td>
                    <td>
                        {{ ucfirst(str_replace('_', ' ', $inventory->condition)) }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center;">
                        No inventory records available.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Total equipment types: {{ $inventories->count() }}
    </div>

</body>
</html>
