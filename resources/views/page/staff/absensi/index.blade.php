@extends("layout.admin.main")

@section("content")
    <section>
        <div class="page-header" style="display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; flex-wrap: wrap;">
            <div>
                <h1>{{ lang("Attendance") }}</h1>
                <p>{{ lang("Check daily employee attendance on a specific date or view full check-in logs.") }}</p>
            </div>
            <div style="display: inline-flex; gap: 8px; flex-wrap: wrap;">
                <a class="btn-primary" href="{{ route('staff.absensi.index', request()->query()) }}">
                    <i class="fa-solid fa-calendar-day"></i>
                    {{ lang("Daily Check") }}
                </a>
                <a class="btn" href="{{ route('staff.absensi.logs', array_filter(['assigned_in' => request('assigned_in')])) }}">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                    {{ lang("Daily Log") }}
                </a>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; margin-bottom: 20px;">
            <div class="card" style="padding: 16px;">
                <div class="date-cell">{{ lang("TOTAL STAFF") }}</div>
                <div style="font-size: 20px; font-weight: 600; margin-top: 6px;">{{ $summary['total_staff'] }}</div>
            </div>
            <div class="card" style="padding: 16px;">
                <div class="date-cell">{{ lang("Checked In") }}</div>
                <div style="font-size: 20px; font-weight: 600; margin-top: 6px; color: #4ade80;">{{ $summary['checked_in'] }}</div>
            </div>
            <div class="card" style="padding: 16px;">
                <div class="date-cell">{{ lang("Not Checked In") }}</div>
                <div style="font-size: 20px; font-weight: 600; margin-top: 6px; color: #f87171;">{{ $summary['not_checked_in'] }}</div>
            </div>
            <div class="card" style="padding: 16px;">
                <div class="date-cell">{{ lang("ATTENDANCE RATE") }}</div>
                <div style="font-size: 20px; font-weight: 600; margin-top: 6px;">{{ $summary['attendance_rate'] }}%</div>
            </div>
        </div>

        <div>
            <div style="display: flex; justify-content: space-between; width: 100%; flex-wrap: wrap; gap: 16px; margin-bottom: 20px;">
                <div style="display: inline-flex; gap: 16px; flex-wrap: wrap;">
                    <div class="form-group form-group-compact" style="margin-bottom: 0;">
                        <label style="white-space: nowrap">{{ lang("Per Page") }}</label>
                        <select name="per_page" onchange="filter(this)">
                            @foreach ([10, 25, 50, 100, "All"] as $per_page_value)
                                <option value="{{ $per_page_value }}" @selected(request('per_page', 10) == $per_page_value)>
                                    {{ $per_page_value == "All" ? lang("All") : $per_page_value }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group form-group-compact" style="margin-bottom: 0;">
                        <label style="white-space: nowrap">{{ lang("Branch") }}</label>
                        <select name="assigned_in" onchange="filter(this)">
                            <option value="">{{ lang("All") }}</option>
                            @foreach ($branches as $branch)
                                <option value="{{ $branch->id }}" @selected(request('assigned_in') == $branch->id)>{{ $branch->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group form-group-compact" style="margin-bottom: 0;">
                        <label style="white-space: nowrap">{{ lang("Status") }}</label>
                        <select name="status" onchange="filter(this)">
                            <option value="">{{ lang("All") }}</option>
                            <option value="checked_in" @selected(request('status') === 'checked_in')>{{ lang("Checked In") }}</option>
                            <option value="not_checked_in" @selected(request('status') === 'not_checked_in')>{{ lang("Not Checked In") }}</option>
                        </select>
                    </div>
                </div>

                <div style="display: inline-flex; align-items: flex-end; gap: 8px; flex-wrap: wrap;">
                    <a
                        class="btn"
                        href="{{ route('staff.absensi.index', array_merge(request()->except('page'), ['date' => $prevDate])) }}"
                        title="{{ lang('Previous Day') }}"
                    >
                        <i class="fa-solid fa-chevron-left"></i>
                    </a>
                    <div class="form-group form-group-compact" style="margin-bottom: 0;">
                        <label style="white-space: nowrap">{{ lang("Date") }}</label>
                        <input
                            type="date"
                            name="date"
                            value="{{ $selectedDate->toDateString() }}"
                            onchange="filter(this)"
                        >
                    </div>
                    <a
                        class="btn"
                        href="{{ route('staff.absensi.index', array_merge(request()->except('page'), ['date' => $nextDate])) }}"
                        title="{{ lang('Next Day') }}"
                    >
                        <i class="fa-solid fa-chevron-right"></i>
                    </a>
                    @unless ($isToday)
                        <a
                            class="btn"
                            href="{{ route('staff.absensi.index', array_merge(request()->except('page'), ['date' => $todayDate])) }}"
                        >
                            {{ lang("Today") }}
                        </a>
                    @endunless
                </div>
            </div>

            <div class="card">
                <div class="toolbar">
                    <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                        <div class="search">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke-width="2">
                                <circle cx="11" cy="11" r="7" />
                                <path d="m21 21-4.3-4.3" />
                            </svg>
                            <input id="implementSearch-input" placeholder="{{ lang("I'm looking for...") }}">
                        </div>
                        <span class="date-cell">
                            <i class="fa-regular fa-calendar" style="margin-right: 4px;"></i>
                            {{ $selectedDate->format('d M Y') }}
                            @if ($isToday)
                                ({{ lang("Today") }})
                            @endif
                        </span>
                    </div>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>{{ lang("STAFF ID") }}</th>
                                <th>{{ lang("NAME") }}</th>
                                <th>{{ lang("ASSIGNED IN") }}</th>
                                <th>{{ lang("ROLE") }}</th>
                                <th style="text-align: center">{{ lang("STATUS") }}</th>
                                <th>{{ lang("CHECK-IN TIME") }}</th>
                                <th style="text-align: center">{{ lang("CHECK-INS") }}</th>
                                <th style="text-align: right">{{ lang("ACTIONS") }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($staffs as $staff)
                                @php
                                    $dayLogs = $staff->absensiLogs;
                                    $hasCheckedIn = $dayLogs->isNotEmpty();
                                    $firstLog = $dayLogs->first();
                                @endphp
                                <tr>
                                    <td><div class="order-id"><span class="dot {{ $hasCheckedIn ? 'dot-success' : '' }}"></span>#{{ $staff->normalizedId() }}</div></td>
                                    <td>
                                        <div class="cashier">
                                            <div class="avatar">{{ strtoupper(substr($staff->name, 0, 1)) }}</div>
                                            {{ $staff->name }}
                                        </div>
                                    </td>
                                    <td>
                                        @if ($staff->branch)
                                            {{ $staff->branch->name }}
                                        @else
                                            <span class="date-cell">{{ lang("Unassigned") }}</span>
                                        @endif
                                    </td>
                                    <td>{{ $staff->role?->name ?? '-' }}</td>
                                    <td style="text-align: center;">
                                        @if ($hasCheckedIn)
                                            <span class="badge success" style="padding-left: 12px;">{{ lang("Checked In") }}</span>
                                        @else
                                            <span class="badge danger" style="padding-left: 12px;">{{ lang("Not Checked In") }}</span>
                                        @endif
                                    </td>
                                    <td class="date-cell" style="white-space: nowrap;">
                                        @if ($hasCheckedIn)
                                            {{ $dayLogs->map(fn ($log) => $log->created_at?->format('H:i'))->filter()->join(' · ') }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td style="text-align: center;">
                                        @if ($hasCheckedIn)
                                            {{ $staff->day_check_ins_count }}x
                                        @else
                                            <span class="date-cell">-</span>
                                        @endif
                                    </td>
                                    <td class="actions">
                                        @if ($dayLogs->count() === 1 && $firstLog)
                                            <a
                                                class="icon-btn primary"
                                                title="{{ lang('View Attendance Photo') }}"
                                                href="{{ asset('storage/'.$firstLog->pict_path) }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                            >
                                                <i class="fa-solid fa-eye"></i>
                                            </a>
                                        @elseif ($dayLogs->count() > 1)
                                            <button
                                                type="button"
                                                class="icon-btn primary open-modal"
                                                title="{{ lang('View Attendance Photos') }}"
                                                data-modal="logsModal-{{ $staff->id }}"
                                            >
                                                <i class="fa-solid fa-images"></i>
                                            </button>
                                        @endif
                                        <a
                                            class="icon-btn edit"
                                            title="{{ lang('View Attendance History') }}"
                                            href="{{ route('staff.absensi.logs', ['staff_id' => $staff->id]) }}"
                                        >
                                            <i class="fa-solid fa-clock-rotate-left"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="8" class="date-cell" style="text-align: center">{{ lang("No data.") }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="footer">{{ $staffs->links() }}</div>
            </div>
        </div>
    </section>

    @foreach ($staffs as $staff)
        @if ($staff->absensiLogs->count() > 1)
            <div class="modal" id="logsModal-{{ $staff->id }}">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="modal-title">
                            <div class="modal-icon">
                                <i class="fa-solid fa-calendar-check"></i>
                            </div>
                            <div>
                                <h2>{{ $staff->name }}</h2>
                                <p>{{ $selectedDate->format('d M Y') }} · {{ $staff->absensiLogs->count() }}x {{ lang("Checked In") }}</p>
                            </div>
                        </div>
                        <button type="button" class="close-modal">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div style="display: flex; flex-direction: column; gap: 10px;">
                            @foreach ($staff->absensiLogs as $index => $log)
                                <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px; padding: 10px 12px; border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 10px;">
                                    <div>
                                        <div style="font-weight: 600;">#{{ $index + 1 }} · {{ $log->created_at?->format('H:i:s') ?? '-' }}</div>
                                        <div class="date-cell">{{ $log->created_at?->format('d M Y') ?? '-' }}</div>
                                    </div>
                                    <a
                                        class="btn-primary"
                                        href="{{ asset('storage/'.$log->pict_path) }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                    >
                                        <i class="fa-solid fa-eye"></i>
                                        {{ lang("View Attendance Photo") }}
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endforeach
@endsection
