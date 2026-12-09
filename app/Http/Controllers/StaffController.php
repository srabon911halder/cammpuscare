<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Notifications\ComplaintStatusUpdated;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class StaffController extends Controller
{
    public function tasks(Request $request)
    {
        $query = $request->user()
            ->assignedComplaints()
            ->with(['student', 'category'])
            ->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(fn ($x) => $x
                ->where('complaint_code', 'like', "%{$search}%")
                ->orWhere('title', 'like', "%{$search}%"));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        return view('staff.tasks', [
            'complaints' => $query->paginate(15)->withQueryString(),
        ]);
    }

    public function updateStatus(Request $request, Complaint $complaint)
    {
        abort_unless($complaint->assigned_to === $request->user()->id, 403);

        $data = $request->validate([
            'status' => ['required', Rule::in([Complaint::STATUS_IN_PROGRESS, Complaint::STATUS_RESOLVED])],
            'staff_remarks' => 'nullable|string|max:1000',
            'completion_notes' => 'nullable|string|max:1500',
            'completion_photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        if (!$complaint->canTransitionTo($data['status'])) {
            throw ValidationException::withMessages([
                'status' => "Cannot change status from '{$complaint->status}' to '{$data['status']}'.",
            ]);
        }

        $oldStatus = $complaint->status;

        if ($data['status'] === Complaint::STATUS_RESOLVED) {
            $data['resolved_at'] = now();
            $data['completion_notes'] = $data['completion_notes'] ?? $data['staff_remarks'] ?? null;
        }

        if ($request->hasFile('completion_photo')) {
            $data['completion_photo_path'] = $request->file('completion_photo')->store('completions', 'public');
        }
        unset($data['completion_photo']);

        $complaint->update($data);

        $remarks = $data['status'] === Complaint::STATUS_RESOLVED
            ? ($data['completion_notes'] ?? 'Marked as resolved by maintenance staff.')
            : ($data['staff_remarks'] ?? 'Work started by maintenance staff.');

        $complaint->recordStatusChange(
            $oldStatus,
            $data['status'],
            $request->user()->id,
            $remarks
        );

        $complaint->student?->notify(new ComplaintStatusUpdated(
            $complaint,
            $oldStatus,
            $data['status'],
            $remarks
        ));

        return back()->with('success', 'Task status updated.');
    }
}
