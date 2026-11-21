<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OffDayRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'reason',
        'leave_type',
        'start_date',
        'end_date',
        'reporting_date',
        'status',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'reporting_date' => 'date',
    ];

    public function getLeaveTypeLabelAttribute(): string
{
    return match ($this->leave_type) {
        'annual_leave' => 'Annual Leave',
        'compassionate_leave' => 'Compassionate Leave',
        'unpaid_leave' => 'Unpaid Leave',
        'study_leave' => 'Study Leave',
        'maternity_leave' => 'Maternity Leave',
        'paternity_leave' => 'Paternity Leave',
        'emergency_leave' => 'Emergency Leave',
        'graduation_leave' => 'Graduation Leave',
        'holiday_compensation' => 'Holiday Compensation',

        default => $this->leave_type
            ? ucwords(str_replace('_', ' ', $this->leave_type))
            : 'Not specified',
    };
}

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}