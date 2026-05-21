<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\MedicineAttachment;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class MedicineHistoryController extends Controller
{
    // Show individual medicine's full history
    public function show(Medicine $medicine): View
    {
        if (auth()->user()?->role !== 'admin') {
            abort(403);
        }

        $medicine->load('pharmacist', 'stocks.user', 'attachments.uploadedBy', 'orders', 'discrepancyAlerts.reviewedByAdmin');

        return view('admin.medicine-history', [
            'medicine' => $medicine,
        ]);
    }

    // Download attachment
    public function downloadAttachment(MedicineAttachment $attachment): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        if (auth()->user()?->role !== 'admin') {
            abort(403);
        }

        // Log the download
        \App\Models\AuditLog::logAction(
            auth()->user(),
            'downloaded_attachment',
            'MedicineAttachment',
            $attachment->id,
            null,
            "Downloaded attachment: {$attachment->original_filename}"
        );

        $filePath = storage_path('app/' . $attachment->file_path);

        if (!file_exists($filePath)) {
            abort(404, 'File not found');
        }

        return response()->download($filePath, $attachment->original_filename);
    }
}
