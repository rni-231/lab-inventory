<?php

namespace App\Http\Controllers;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Inventory;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class InventoryExportController extends Controller
{
    public function exportCsv(): StreamedResponse
    {
        $inventories = Inventory::with(['category', 'location'])
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $filename = 'inventory-report-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($inventories) {

            $file = fopen('php://output', 'w');

            // UTF-8 BOM for Microsoft Excel compatibility
            fwrite($file, "\xEF\xBB\xBF");

            // CSV headers
            fputcsv($file, [
                'Code',
                'Equipment Name',
                'Category',
                'Location',
                'Total Quantity',
                'Available Quantity',
                'Condition',
                'Description'
            ]);

            foreach ($inventories as $inventory) {
                fputcsv($file, [
                    $inventory->code,
                    $inventory->name,
                    $inventory->category->name ?? '-',
                    $inventory->location->name ?? '-',
                    $inventory->total_quantity,
                    $inventory->available_quantity,
                    ucfirst(str_replace('_', ' ', $inventory->condition)),
                    $inventory->description ?? '-'
                ]);
            }

            fclose($file);

        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function exportPdf()
    {
        $inventories = Inventory::with(['category', 'location'])
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $pdf = Pdf::loadView('user.inventories.pdf', compact('inventories'));

        $pdf->setPaper('a4', 'landscape');

        return $pdf->download(
            'inventory-report-' . now()->format('Y-m-d') . '.pdf'
        );
    }

}
