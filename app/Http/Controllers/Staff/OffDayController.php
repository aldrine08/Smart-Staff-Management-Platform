<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\OffDayRequest;
use Illuminate\Support\Facades\Mail;
use App\Mail\OffDayRequestMail;
use Illuminate\Support\Facades\Auth;
use App\Models\OffDay;
use Carbon\CarbonImmutable;
use Illuminate\Validation\ValidationException;
use App\Models\User;
use Illuminate\Support\Facades\DB;


class OffDayController extends Controller
{
    public function index(Request $request)
{
    $userId = Auth::id();

    $query = OffDayRequest::where('user_id', $userId);

    if ($request->has('filter')) {
        if ($request->filter === 'pending') {
            $query->where('status', 'pending');
        } elseif ($request->filter === 'approved') {
            $query->where('status', 'approved');
        }
    }

    $offDays = $query->orderBy('created_at', 'desc')->get();

    return view('staff.offdays.index', compact('offDays'));
}

    
public function store(Request $request)
{
    $validated = $request->validateWithBag('offday', [
        'leave_type' => [
    'required',
    'in:annual_leave,compassionate_leave,unpaid_leave,study_leave,maternity_leave,paternity_leave,emergency_leave,graduation_leave,holiday_compensation',],


        'start_date' => [
            'required',
            'date_format:Y-m-d',
        ],

        'end_date' => [
            'required',
            'date_format:Y-m-d',
            'after_or_equal:start_date',
        ],

        'reporting_date' => [
            'required',
            'date_format:Y-m-d',
            'after:end_date',
        ],

        'reason' => [
            'required',
            'string',
            'max:600',
        ],
    ]);

    $start = CarbonImmutable::parse(
        $validated['start_date']
    )->startOfDay();

    $end = CarbonImmutable::parse(
        $validated['end_date']
    )->startOfDay();

    $reportingDate = CarbonImmutable::parse(
        $validated['reporting_date']
    )->startOfDay();

    // Both the start date and end date are counted.
    // Reporting date is excluded.

    $days = (int) $start->diffInDays($end) + 1;

    if ($days > config('offdays.maximum_request_days', 366)) {
    throw ValidationException::withMessages([
        'end_date' => 'The requested duration is too long.',
    ])->errorBag('offday');
}

    $user = $request->user();

    if ($user->role !== 'staff') {
        abort(403);
    }

    // Preserve the existing department-policy requirement.

    $department = $user->department;

if (
    !$department ||
    !$user->unit ||
    (int) $department->admin_id !== (int) $user->unit->admin_id
) {
    throw ValidationException::withMessages([
        'start_date' =>
            'Your department or unit assignment is invalid. Please contact your administrator.',
    ])->errorBag('offday');
}

// Annual Leave must follow the existing ledger policy.
if (
    $validated['leave_type'] === 'annual_leave' &&
    (
        !$department->offDaySetting?->is_enabled ||
        !config('offdays.go_live_at')
    )
) {
    throw ValidationException::withMessages([
        'leave_type' =>
            'Annual Leave applications are unavailable until the annual leave ledger is activated for your department.',
    ])->errorBag('offday');
}

    // Preserve the employment start-date validation.

    if (
    !$user->start_date ||
    $start->lessThan(
        CarbonImmutable::parse($user->start_date)->startOfDay()
    )
) {
    throw ValidationException::withMessages([
        'start_date' =>
            'Off-day dates cannot precede your employment start date.',
    ])->errorBag('offday');
}

    DB::transaction(function () use (
        $user,
        $validated,
        $start,
        $end,
        $reportingDate
    ) {

        User::query()
            ->whereKey($user->id)
            ->lockForUpdate()
            ->firstOrFail();

        // Inclusive date-range overlap check.

        $overlap = OffDayRequest::query()
            ->where('user_id', $user->id)
            ->whereIn('status', ['pending', 'approved'])
            ->whereDate('start_date', '<=', $end->toDateString())
            ->whereDate('end_date', '>=', $start->toDateString())
            ->exists();

        if ($overlap) {
    throw ValidationException::withMessages([
        'start_date' =>
            'You already have a pending or approved request overlapping these dates.',
    ])->errorBag('offday');
}

        OffDayRequest::create([
            'user_id' => $user->id,
            'leave_type' => $validated['leave_type'],
            'start_date' => $start->toDateString(),
            'end_date' => $end->toDateString(),
            'reporting_date' => $reportingDate->toDateString(),
            'reason' => $validated['reason'],
            'status' => 'pending',
        ]);

    }, 3);

    return redirect()
        ->route('offdays.index')
        ->with(
            'success',
            'Your off-day request has been submitted successfully.'
        );
}


    public function edit($id)
{
    $offDay = \App\Models\OffDayRequest::findOrFail($id);

    if ($offDay->user_id !== auth()->id()) {
        abort(403);
    }

    if ($offDay->status !== 'pending') {
        return redirect()->route('offdays.index')
            ->with('error', 'Only pending requests can be edited.');
    }

    return view('staff.offdays.edit', compact('offDay'));
}

public function update(Request $request, $id)
{
    $offDay = OffDayRequest::findOrFail($id);

    if ($offDay->user_id !== auth()->id()) {
        abort(403);
    }

    if ($offDay->status !== 'pending') {
        return redirect()
            ->route('offdays.index')
            ->with('error', 'Cannot update processed request.');
    }

    $validated = $request->validate([
        'leave_type' => [
    'sometimes',
    'required',
    'in:annual_leave,compassionate_leave,unpaid_leave,study_leave,maternity_leave,paternity_leave,emergency_leave,graduation_leave,holiday_compensation',],

        'start_date' => [
            'required',
            'date_format:Y-m-d',
        ],

        'end_date' => [
            'required',
            'date_format:Y-m-d',
            'after_or_equal:start_date',
        ],

        'reporting_date' => [
            'required',
            'date_format:Y-m-d',
            'after:end_date',
        ],

        'reason' => [
            'required',
            'string',
            'max:600',
        ],
    ]);

    $start = CarbonImmutable::parse($validated['start_date'])
        ->startOfDay();

    $end = CarbonImmutable::parse($validated['end_date'])
        ->startOfDay();

    $days = (int) $start->diffInDays($end) + 1;

    if ($days > config('offdays.maximum_request_days', 366)) {
        throw ValidationException::withMessages([
            'end_date' => 'The requested duration is too long.',
        ]);
    }

    $user = $request->user();

    if (
        !$user->start_date ||
        $start->lessThan(
            CarbonImmutable::parse($user->start_date)->startOfDay()
        )
    ) {
        throw ValidationException::withMessages([
            'start_date' =>
                'Off-day dates cannot precede your employment start date.',
        ]);
    }

    // Inclusive overlap check, excluding this request.

    $hasOverlap = OffDayRequest::query()
        ->where('user_id', $user->id)
        ->where('id', '!=', $offDay->id)
        ->whereIn('status', ['pending', 'approved'])
        ->whereDate('start_date', '<=', $end->toDateString())
        ->whereDate('end_date', '>=', $start->toDateString())
        ->exists();

    if ($hasOverlap) {
        throw ValidationException::withMessages([
            'start_date' =>
                'Another pending or approved request overlaps these dates.',
        ]);
    }

    $offDay->update($validated);

    return redirect()
        ->route('offdays.index')
        ->with('success', 'Off day request updated successfully.');
}
}
