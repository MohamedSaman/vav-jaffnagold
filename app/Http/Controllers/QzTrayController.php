<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Services\QzTrayService;
use Illuminate\Http\Request;

class QzTrayController extends Controller
{
    public function certificate(QzTrayService $qzTray)
    {
        return response($qzTray->getCertificate(), 200)
            ->header('Content-Type', 'text/plain; charset=UTF-8')
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate');
    }

    public function downloadCertificate(QzTrayService $qzTray)
    {
        $cert = $qzTray->getCertificate();

        return response($cert, 200, [
            'Content-Type' => 'application/x-x509-ca-cert',
            'Content-Disposition' => 'attachment; filename="jaffnagold-qz-certificate.crt"',
        ]);
    }

    public function sign(Request $request, QzTrayService $qzTray)
    {
        $toSign = (string) ($request->input('request') ?? $request->query('request') ?? $request->getContent());

        if ($toSign === '') {
            return response('Missing request payload', 422);
        }

        return response($qzTray->sign($toSign), 200)
            ->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    public function getPrinterSetting()
    {
        $defaultPrinter = Setting::where('key', 'pos_bill_printer_name')->value('value') ?? '';

        return response()->json([
            'printer_name' => $defaultPrinter,
        ]);
    }

    public function savePrinterSetting(Request $request)
    {
        $validated = $request->validate([
            'printer_name' => 'nullable|string|max:255',
        ]);

        $printerName = trim((string) ($validated['printer_name'] ?? ''));

        Setting::updateOrCreate(
            ['key' => 'pos_bill_printer_name'],
            ['value' => $printerName, 'date' => now()]
        );

        return response()->json([
            'status' => 'success',
            'printer_name' => $printerName,
        ]);
    }
}
