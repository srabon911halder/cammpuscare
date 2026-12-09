<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Complaint;
use App\Models\Feedback;
use App\Models\User;
use App\Notifications\ComplaintStatusUpdated;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class AdminController extends Controller
{
    public function complaints(Request $request)
    {
        $q = Complaint::with(['student', 'category', 'staff'])->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $q->where(fn ($x) => $x
                ->where('complaint_code', 'like', "%{$search}%")
                ->orWhere('title', 'like', "%{$search}%"));
        }

        if ($request->filled('status')) {
            $q->where('status', $request->status);
        }

        if ($request->filled('category_id')) {
            $q->where('category_id', $request->category_id);
        }

        if ($request->filled('priority')) {
            $q->where('priority', $request->priority);
        }

        if ($request->filled('assigned_to')) {
            if ($request->assigned_to === 'unassigned') {
                $q->whereNull('assigned_to');
            } else {
                $q->where('assigned_to', $request->assigned_to);
            }
        }

        if ($request->filled('date_from')) {
            $q->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $q->whereDate('created_at', '<=', $request->date_to);
        }

        return view('admin.complaints', [
            'complaints' => $q->paginate(15)->withQueryString(),
            'categories' => Category::orderBy('name')->get(),
            'staffUsers' => User::where('role', 'staff')->orderBy('name')->get(),
        ]);
    }

    public function assign(Request $request, Complaint $complaint)
    {
        if (!$complaint->canTransitionTo(Complaint::STATUS_ASSIGNED)) {
            throw ValidationException::withMessages([
                'status' => "Cannot assign a complaint with status '{$complaint->status}'.",
            ]);
        }

        $data = $request->validate([
            'assigned_to' => 'required|exists:users,id',
            'priority' => 'required|in:Low,Normal,High,Urgent',
        ]);

        $staff = User::whereKey($data['assigned_to'])
            ->where('role', 'staff')
            ->where('is_active', true)
            ->first();

        if (!$staff) {
            throw ValidationException::withMessages([
                'assigned_to' => 'Selected staff member must be an active maintenance staff account.',
            ]);
        }

        $oldStatus = $complaint->status;

        $complaint->update([
            'assigned_to' => $staff->id,
            'priority' => $data['priority'],
            'status' => Complaint::STATUS_ASSIGNED,
        ]);

        $remarks = "Assigned to {$staff->name} (Priority: {$data['priority']}).";

        $complaint->recordStatusChange(
            $oldStatus,
            Complaint::STATUS_ASSIGNED,
            $request->user()->id,
            $remarks
        );

        $complaint->student?->notify(new ComplaintStatusUpdated(
            $complaint,
            $oldStatus,
            Complaint::STATUS_ASSIGNED,
            $remarks
        ));

        $staff->notify(new ComplaintStatusUpdated(
            $complaint,
            $oldStatus,
            Complaint::STATUS_ASSIGNED,
            "Priority: {$data['priority']}",
            "New task assigned: {$complaint->complaint_code} ({$complaint->title})."
        ));

        return back()->with('success', 'Complaint assigned to maintenance staff.');
    }

    public function reject(Request $request, Complaint $complaint)
    {
        if (!$complaint->canTransitionTo(Complaint::STATUS_REJECTED)) {
            throw ValidationException::withMessages([
                'status' => "Cannot reject a complaint with status '{$complaint->status}'.",
            ]);
        }

        $request->validate(['reason' => 'required|string|max:500']);

        $oldStatus = $complaint->status;

        $complaint->update([
            'status' => Complaint::STATUS_REJECTED,
            'staff_remarks' => $request->reason,
        ]);

        $complaint->recordStatusChange(
            $oldStatus,
            Complaint::STATUS_REJECTED,
            $request->user()->id,
            $request->reason
        );

        $complaint->student?->notify(new ComplaintStatusUpdated(
            $complaint,
            $oldStatus,
            Complaint::STATUS_REJECTED,
            $request->reason
        ));

        return back()->with('success', 'Complaint rejected.');
    }

    public function close(Request $request, Complaint $complaint)
    {
        if (!$complaint->canTransitionTo(Complaint::STATUS_CLOSED)) {
            throw ValidationException::withMessages([
                'status' => 'Only resolved complaints can be marked as closed.',
            ]);
        }

        $oldStatus = $complaint->status;

        $complaint->update([
            'status' => Complaint::STATUS_CLOSED,
            'closed_at' => now(),
        ]);

        $complaint->recordStatusChange(
            $oldStatus,
            Complaint::STATUS_CLOSED,
            $request->user()->id,
            'Complaint closed by administrator.'
        );

        $complaint->student?->notify(new ComplaintStatusUpdated(
            $complaint,
            $oldStatus,
            Complaint::STATUS_CLOSED
        ));

        return back()->with('success', 'Complaint closed.');
    }

    public function users()
    {
        return view('admin.users', ['users' => User::latest()->paginate(15)]);
    }

    public function createStaff(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:30',
            'password' => ['required', Password::min(8)],
        ]);

        $data['role'] = 'staff';
        $data['is_active'] = true;

        User::create($data);

        return back()->with('success', 'Staff account created.');
    }

    public function updateStaff(Request $request, User $user)
    {
        abort_unless($user->role === 'staff', 404);

        $data = $request->validate([
            'name' => 'required|string|max:120',
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => 'nullable|string|max:30',
            'password' => ['nullable', Password::min(8)],
        ]);

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $user->update($data);

        return back()->with('success', 'Staff account updated.');
    }

    public function toggleStaffStatus(User $user)
    {
        abort_unless($user->role === 'staff', 404);

        $user->update(['is_active' => !$user->is_active]);

        $state = $user->is_active ? 'activated' : 'deactivated';
        return back()->with('success', "Staff account {$state}.");
    }

    public function categories()
    {
        return view('admin.categories', [
            'categories' => Category::withCount('complaints')->orderBy('name')->get(),
        ]);
    }

    public function createCategory(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100|unique:categories,name',
            'description' => 'nullable|string|max:500',
        ]);

        Category::create($data + ['is_active' => true]);

        return back()->with('success', 'Category added.');
    }

    public function updateCategory(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('categories', 'name')->ignore($category->id)],
            'description' => 'nullable|string|max:500',
        ]);

        $category->update($data);

        return back()->with('success', 'Category updated.');
    }

    public function toggleCategoryStatus(Category $category)
    {
        $category->update(['is_active' => !$category->is_active]);

        $state = $category->is_active ? 'activated' : 'deactivated';
        return back()->with('success', "Category {$state}.");
    }

    public function deleteCategory(Category $category)
    {
        if ($category->complaints()->exists()) {
            return back()->withErrors([
                'category' => 'Cannot delete a category that is still used by existing complaints. Deactivate it instead.',
            ]);
        }

        $category->delete();

        return back()->with('success', 'Category deleted.');
    }

    public function reports()
    {
        $byStatus = Complaint::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $byCategory = Category::withCount('complaints')
            ->orderByDesc('complaints_count')
            ->get();

        $byPriority = Complaint::selectRaw('priority, COUNT(*) as total')
            ->groupBy('priority')
            ->pluck('total', 'priority');

        $resolvedComplaints = Complaint::whereNotNull('resolved_at')
            ->get(['created_at', 'resolved_at']);

        $averageHours = $resolvedComplaints->isNotEmpty()
            ? $resolvedComplaints->avg(fn ($c) => $c->created_at->diffInMinutes($c->resolved_at) / 60)
            : null;

        $totalComplaints = array_sum($byStatus->toArray());
        $resolvedCount = ($byStatus['Resolved'] ?? 0) + ($byStatus['Closed'] ?? 0);
        $resolutionRate = $totalComplaints > 0 ? round(($resolvedCount / $totalComplaints) * 100, 1) : 0;

        $averageRating = Feedback::avg('rating');
        $feedbackCount = Feedback::count();

        $staffPerformance = User::where('role', 'staff')
            ->withCount([
                'assignedComplaints as total_assigned',
                'assignedComplaints as active_count' => fn ($q) => $q->whereIn('status', [Complaint::STATUS_ASSIGNED, Complaint::STATUS_IN_PROGRESS]),
                'assignedComplaints as resolved_count' => fn ($q) => $q->whereIn('status', [Complaint::STATUS_RESOLVED, Complaint::STATUS_CLOSED]),
            ])
            ->orderByDesc('resolved_count')
            ->get();

        return view('admin.reports', compact(
            'byStatus',
            'byCategory',
            'byPriority',
            'averageHours',
            'totalComplaints',
            'resolutionRate',
            'averageRating',
            'feedbackCount',
            'staffPerformance'
        ));
    }
}
