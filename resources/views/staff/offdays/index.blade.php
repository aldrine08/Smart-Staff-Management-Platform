<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            My Leave Requests
        </h2>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">

        {{-- SUCCESS MESSAGE --}}
        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-4 rounded-xl mb-4">
                {{ session('success') }}
            </div>
        @endif

        {{-- ERROR MESSAGE --}}
        @if(session('error'))
            <div class="bg-red-100 text-red-800 p-4 rounded-xl mb-4">
                {{ session('error') }}
            </div>
        @endif

        {{-- INFORMATION NOTICE --}}
        <div class="rounded-xl bg-blue-50 border border-blue-200
                    p-4 mb-6 text-sm text-blue-900">

            <strong>How leave requests work:</strong>

            <p class="mt-2">
                Pending requests are awaiting an administrator's
                decision and do not yet reduce your recorded Annual
                Leave ledger balance.
            </p>

            <p class="mt-2">
                Only approved Annual Leave requests are deducted
                from the Annual Leave ledger.
            </p>

        </div>

        {{-- PAGE HEADING --}}
        <div class="mb-6">
            <h3 class="text-xl font-bold text-gray-800">
                My Submitted Applications
            </h3>

            <p class="text-sm text-gray-500 mt-1">
                View the leave categories, dates and status
                of all your submitted applications.
            </p>
        </div>

        {{-- REQUEST LIST --}}
        @if($offDays->isEmpty())

            <div class="bg-white rounded-2xl shadow p-10 text-center">

                <div class="text-5xl mb-3">📋</div>

                <h3 class="text-lg font-bold text-gray-800">
                    No Leave Applications Yet
                </h3>

                <p class="text-gray-500 text-sm mt-2">
                    You have not submitted any leave applications.
                </p>

            </div>

        @else

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                @foreach($offDays as $offDay)

                    @php
                        $start = \Carbon\CarbonImmutable::parse(
                            $offDay->start_date
                        )->startOfDay();

                        $end = \Carbon\CarbonImmutable::parse(
                            $offDay->end_date
                        )->startOfDay();

                        // Both start and end dates are counted.
                        // Reporting date is excluded.

                        $requestedDays = $offDay->reporting_date
                            && $end->greaterThanOrEqualTo($start)
                            ? (int) $start->diffInDays($end) + 1
                            : 0;

                        $statusClasses = match($offDay->status) {
                            'pending' =>
                                'bg-amber-100 text-amber-800',

                            'approved' =>
                                'bg-green-100 text-green-800',

                            'declined' =>
                                'bg-red-100 text-red-800',

                            default =>
                                'bg-gray-100 text-gray-700',
                        };
                    @endphp

                    <div class="bg-white rounded-2xl shadow-md
                                border border-gray-100
                                overflow-hidden flex flex-col">

                        {{-- CARD HEADER --}}
                        <div class="bg-gradient-to-r
                                    from-indigo-700 to-purple-700
                                    p-5 text-white">

                            <div class="flex items-center justify-between gap-3">

                                <h3 class="text-lg font-bold">
                                    Leave Application #{{ $offDay->id }}
                                </h3>

                                <span class="text-xs px-3 py-1
                                             rounded-full bg-white/20
                                             font-semibold">
                                    {{ ucfirst($offDay->status) }}
                                </span>

                            </div>

                            <p class="text-indigo-100 text-xs mt-2">
                                Submitted:
                                {{ $offDay->created_at
                                    ? $offDay->created_at->format('d M Y, h:i A')
                                    : 'N/A' }}
                            </p>

                        </div>

                        {{-- CARD BODY --}}
                        <div class="p-5 flex-1 space-y-4">

                            {{-- LEAVE TYPE --}}
                            <div class="rounded-xl bg-purple-50
                                        border border-purple-100 p-4">

                                <p class="text-xs font-semibold
                                          uppercase tracking-wide
                                          text-purple-600">
                                    Leave Category
                                </p>

                                <p class="text-lg font-bold
                                          text-purple-900 mt-1">
                                    {{ $offDay->leave_type_label }}
                                </p>

                            </div>

                            {{-- START DATE --}}
                            <div>
                                <p class="text-xs text-gray-500">
                                    Start Date
                                </p>

                                <p class="font-semibold text-gray-800 mt-1">
                                    {{ $start->format('d M Y') }}
                                </p>
                            </div>

                            {{-- END DATE --}}
                            <div>
                                <p class="text-xs text-gray-500">
                                    Final Day of Leave
                                </p>

                                <p class="font-semibold text-gray-800 mt-1">
                                    {{ $end->format('d M Y') }}
                                </p>
                            </div>

                            {{-- REPORTING DATE --}}
                            <div class="rounded-xl bg-blue-50
                                        border border-blue-100 p-3">

                                <p class="text-xs font-semibold text-blue-700">
                                    Reporting Date (Return to Work)
                                </p>

                                <p class="font-bold text-blue-900 mt-1">
                                    {{ $offDay->reporting_date
                                        ? $offDay->reporting_date->format('d M Y')
                                        : 'Not recorded (legacy request)' }}
                                </p>

                            </div>

                            {{-- REQUESTED DURATION --}}
                            <div>

                                <span class="inline-flex items-center
                                             rounded-lg bg-indigo-50
                                             px-3 py-2 text-sm
                                             font-semibold text-indigo-700">

                                    Requested Duration:
                                    {{ $requestedDays }}

                                    {{ $requestedDays === 1
                                        ? 'calendar day'
                                        : 'calendar days' }}

                                </span>

                            </div>

                            {{-- REASON --}}
                            <div>

                                <p class="text-xs font-semibold
                                          text-gray-500">
                                    Reason for Application
                                </p>

                                <p class="text-sm text-gray-800 mt-1 break-words">
                                    {{ $offDay->reason }}
                                </p>

                            </div>

                            {{-- STATUS --}}
                            <div class="border-t border-gray-100 pt-3">

                                <p class="text-xs text-gray-500 mb-2">
                                    Application Status
                                </p>

                                <span class="inline-flex px-4 py-2
                                             rounded-full text-sm
                                             font-bold {{ $statusClasses }}">
                                    {{ ucfirst($offDay->status) }}
                                </span>

                            </div>

                        </div>

                        {{-- CARD FOOTER --}}
                        @if($offDay->status === 'pending')

                            <div class="border-t border-gray-100 p-5">

                                <a href="{{ route('offdays.edit', $offDay->id) }}"
                                   class="inline-flex items-center justify-center
                                          w-full bg-blue-600 text-white
                                          px-4 py-2.5 rounded-xl
                                          font-semibold text-sm
                                          hover:bg-blue-700 transition">

                                    ✏️ Edit Application

                                </a>

                            </div>

                        @else

                            <div class="border-t border-gray-100 p-4">

                                <p class="text-xs text-gray-500 text-center">
                                    This application has already been
                                    {{ strtolower($offDay->status) }}.
                                </p>

                            </div>

                        @endif

                    </div>

                @endforeach

            </div>

        @endif

    </div>

    {{-- FOOTER --}}
    <footer class="text-center text-gray-500 text-sm py-6
                   border-t border-gray-200 mt-8">

        © {{ date('Y') }} {{ config('app.name') }}
        — Staff Management System

    </footer>

</x-app-layout>
