<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Complaint extends Model
{
    public const STATUS_PENDING = 'Pending';
    public const STATUS_ASSIGNED = 'Assigned';
    public const STATUS_IN_PROGRESS = 'In Progress';
    public const STATUS_RESOLVED = 'Resolved';
    public const STATUS_CLOSED = 'Closed';
    public const STATUS_REJECTED = 'Rejected';

    public const ALLOWED_TRANSITIONS = [
        self::STATUS_PENDING => [self::STATUS_ASSIGNED, self::STATUS_REJECTED],
        self::STATUS_ASSIGNED => [self::STATUS_ASSIGNED, self::STATUS_IN_PROGRESS, self::STATUS_RESOLVED, self::STATUS_REJECTED],
        self::STATUS_IN_PROGRESS => [self::STATUS_IN_PROGRESS, self::STATUS_RESOLVED, self::STATUS_REJECTED],
        self::STATUS_RESOLVED => [self::STATUS_CLOSED],
        self::STATUS_CLOSED => [],
        self::STATUS_REJECTED => [],
    ];

    protected $fillable = [
        'complaint_code',
        'student_id',
        'category_id',
        'assigned_to',
        'title',
        'description',
        'location',
        'photo_path',
        'completion_photo_path',
        'status',
        'priority',
        'staff_remarks',
        'completion_notes',
        'resolved_at',
        'closed_at',
    ];

    protected function casts(): array
    {
        return [
            'resolved_at' => 'datetime',
            'closed_at' => 'datetime',
        ];
    }

    public function canTransitionTo(string $newStatus): bool
    {
        $allowed = self::ALLOWED_TRANSITIONS[$this->status] ?? [];

        return in_array($newStatus, $allowed, true);
    }

    public function recordStatusChange(
        ?string $oldStatus,
        string $newStatus,
        ?int $changedBy = null,
        ?string $remarks = null
    ): ComplaintStatusHistory {
        return $this->statusHistories()->create([
            'changed_by' => $changedBy,
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
            'remarks' => $remarks,
            'created_at' => now(),
        ]);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function feedback(): HasOne
    {
        return $this->hasOne(Feedback::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(ComplaintStatusHistory::class)
            ->orderBy('created_at')
            ->orderBy('id');
    }
}
