<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Complaint;
use App\Models\User;
use App\Notifications\ComplaintStatusUpdated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ComplaintController extends Controller
{
    public function index(Request $request)
    {
        $query = Complaint::with(['student', 'category', 'staff'])->latest();

        if ($request->user()->role === 'student') {
            $query->where('student_id', $request->user()->id);
        } elseif ($request->user()->role === 'staff') {
            $query->where('assigned_to', $request->user()->id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(fn ($x) => $x
                ->where('complaint_code', 'like', "%{$search}%")
                ->orWhere('title', 'like', "%{$search}%"));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        return view('complaints.index', [
            'complaints' => $query->paginate(12)->withQueryString(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        return view('complaints.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:150',
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where('is_active', true),
            ],
            'location' => 'required|string|max:180',
            'description' => 'required|string|min:10|max:3000',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request->file('photo')->store('complaints', 'public');
        }
        unset($data['photo']);

        $data['student_id'] = $request->user()->id;
        $data['complaint_code'] = 'CC-' . now()->format('ymd') . '-' . strtoupper(Str::random(5));
        $data['status'] = Complaint::STATUS_PENDING;
        $data['priority'] = 'Normal';

        $complaint = Complaint::create($data);

        $complaint->recordStatusChange(
            null,
            Complaint::STATUS_PENDING,
            $request->user()->id,
            'Complaint submitted by student.'
        );

        $admins = User::where('role', 'admin')->where('is_active', true)->get();
        if ($admins->isNotEmpty()) {
            Notification::send(
                $admins,
                new ComplaintStatusUpdated(
                    $complaint,
                    null,
                    Complaint::STATUS_PENDING,
                    null,
                    "New complaint {$complaint->complaint_code} submitted by {$request->user()->name}."
                )
            );
        }

        return redirect()->route('complaints.show', $complaint)
            ->with('success', 'Complaint submitted successfully. Your ID: ' . $complaint->complaint_code);
    }

    public function show(Request $request, Complaint $complaint)
    {
        $user = $request->user();
        $allowed = $user->role === 'admin'
            || ($user->role === 'student' && $complaint->student_id === $user->id)
            || ($user->role === 'staff' && $complaint->assigned_to === $user->id);

        abort_unless($allowed, 403);

        $complaint->load(['student', 'category', 'staff', 'feedback', 'statusHistories.changer']);

        $staffUsers = $user->role === 'admin'
            ? User::where('role', 'staff')->where('is_active', true)->orderBy('name')->get()
            : collect();

        return view('complaints.show', compact('complaint', 'staffUsers'));
    }

    public function photo(Request $request, Complaint $complaint, string $type)
    {
        $user = $request->user();
        $allowed = $user->role === 'admin'
            || ($user->role === 'student' && $complaint->student_id === $user->id)
            || ($user->role === 'staff' && $complaint->assigned_to === $user->id);

        abort_unless($allowed, 403);

        $path = $type === 'completion'
            ? $complaint->completion_photo_path
            : $complaint->photo_path;

        abort_unless($path && Storage::disk('public')->exists($path), 404);

        return Storage::disk('public')->response($path);
    }
}
