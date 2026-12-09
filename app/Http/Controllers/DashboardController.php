<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Complaint;
use App\Models\ComplaintStatusHistory;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $unreadNotifications = $user->unreadNotifications()->latest()->take(10)->get();

        if ($user->role === 'admin') {
            $stats = [
                'total' => Complaint::count(),
                'pending' => Complaint::where('status', Complaint::STATUS_PENDING)->count(),
                'active' => Complaint::whereIn('status', [Complaint::STATUS_ASSIGNED, Complaint::STATUS_IN_PROGRESS])->count(),
                'resolved' => Complaint::whereIn('status', [Complaint::STATUS_RESOLVED, Complaint::STATUS_CLOSED])->count(),
                'rejected' => Complaint::where('status', Complaint::STATUS_REJECTED)->count(),
                'staff' => User::where('role', 'staff')->where('is_active', true)->count(),
            ];

            $resolvedComplaints = Complaint::whereNotNull('resolved_at')->get(['created_at', 'resolved_at']);
            $averageHours = $resolvedComplaints->isNotEmpty()
                ? $resolvedComplaints->avg(fn ($c) => $c->created_at->diffInMinutes($c->resolved_at) / 60)
                : null;

            $byCategory = Category::withCount('complaints')->orderByDesc('complaints_count')->get();

            $startMonth = now()->subMonths(5)->startOfMonth();
            $monthlyRaw = Complaint::where('created_at', '>=', $startMonth)
                ->get(['created_at'])
                ->groupBy(fn ($c) => $c->created_at->format('Y-m'));

            $monthlyStats = collect();
            for ($i = 5; $i >= 0; $i--) {
                $month = now()->subMonths($i);
                $key = $month->format('Y-m');
                $monthlyStats->push([
                    'label' => $month->format('M Y'),
                    'count' => isset($monthlyRaw[$key]) ? $monthlyRaw[$key]->count() : 0,
                ]);
            }

            $recent = Complaint::with(['student', 'category', 'staff'])->latest()->take(8)->get();

            return view('dashboard', compact(
                'stats',
                'recent',
                'unreadNotifications',
                'averageHours',
                'byCategory',
                'monthlyStats'
            ));
        }

        if ($user->role === 'staff') {
            $stats = [
                'total' => $user->assignedComplaints()->count(),
                'pending' => $user->assignedComplaints()->where('status', Complaint::STATUS_ASSIGNED)->count(),
                'in_progress' => $user->assignedComplaints()->where('status', Complaint::STATUS_IN_PROGRESS)->count(),
                'resolved' => $user->assignedComplaints()->whereIn('status', [Complaint::STATUS_RESOLVED, Complaint::STATUS_CLOSED])->count(),
            ];
            $recent = $user->assignedComplaints()->with(['student', 'category'])->latest()->take(8)->get();
            $recentActivity = ComplaintStatusHistory::with(['complaint', 'changer'])
                ->whereHas('complaint', fn ($q) => $q->where('assigned_to', $user->id))
                ->latest('created_at')
                ->take(6)
                ->get();

            return view('dashboard', compact('stats', 'recent', 'unreadNotifications', 'recentActivity'));
        }

        $stats = [
            'total' => $user->complaints()->count(),
            'pending' => $user->complaints()->where('status', Complaint::STATUS_PENDING)->count(),
            'in_progress' => $user->complaints()->whereIn('status', [Complaint::STATUS_ASSIGNED, Complaint::STATUS_IN_PROGRESS])->count(),
            'resolved' => $user->complaints()->whereIn('status', [Complaint::STATUS_RESOLVED, Complaint::STATUS_CLOSED])->count(),
        ];
        $recent = $user->complaints()->with(['category', 'staff'])->latest()->take(8)->get();
        $recentActivity = ComplaintStatusHistory::with(['complaint', 'changer'])
            ->whereHas('complaint', fn ($q) => $q->where('student_id', $user->id))
            ->latest('created_at')
            ->take(6)
            ->get();

        return view('dashboard', compact('stats', 'recent', 'unreadNotifications', 'recentActivity'));
    }
}
