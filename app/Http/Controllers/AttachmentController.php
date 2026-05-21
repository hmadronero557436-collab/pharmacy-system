<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\MedicineAttachment;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class AttachmentController extends Controller
{
    // Store attachment
    public function store(Request $request, Medicine $medicine): RedirectResponse
    {
        if (auth()->user()?->role !== 'admin') {
            abort(403);
        }

        $validated = $request->validate([
            'type' => ['required', 'in:' . implode(',', array_keys(MedicineAttachment::getTypes()))],
            'file' => ['required', 'file', 'max:10240'], // 10MB max
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        if ($request->file('file')) {
            $file = $request->file('file');
            
            // Store file
            $path = $file->store('medicine-attachments/' . $medicine->id, 'local');

            // Create attachment record
            MedicineAttachment::create([
                'medicine_id' => $medicine->id,
                'uploaded_by' => auth()->id(),
                'type' => $validated['type'],
                'original_filename' => $file->getClientOriginalName(),
                'file_path' => $path,
                'mime_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
                'description' => $validated['description'] ?? null,
            ]);

            // Log the action
            \App\Models\AuditLog::logAction(
                auth()->user(),
                'uploaded_attachment',
                'MedicineAttachment',
                null,
                null,
                "Uploaded {$validated['type']} for medicine: {$medicine->name}"
            );
        }

        return back()->with('success', 'Attachment uploaded successfully');
    }

    // Delete attachment
    public function destroy(MedicineAttachment $attachment): RedirectResponse
    {
        if (auth()->user()?->role !== 'admin') {
            abort(403);
        }

        $medicineName = $attachment->medicine->name;

        // Delete file
        if (file_exists(storage_path('app/' . $attachment->file_path))) {
            unlink(storage_path('app/' . $attachment->file_path));
        }

        // Log the action
        \App\Models\AuditLog::logAction(
            auth()->user(),
            'deleted_attachment',
            'MedicineAttachment',
            $attachment->id,
            null,
            "Deleted attachment from medicine: {$medicineName}"
        );

        $attachment->delete();

        return back()->with('success', 'Attachment deleted successfully');
    }
}
