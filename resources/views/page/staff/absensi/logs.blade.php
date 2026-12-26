@extends("layout.admin.main")

@section("content")
    @php
        $hasFilters = request()->filled('assigned_in')
            || request()->filled('branch_id')
            || request()->filled('staff_id')
            || request()->filled('start_date')
            || request()->filled('end_date');
    @endphp
    <section>
        <div class="page-header" style="display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; flex-wrap: wrap;">
            <div>
                <h1>{{ lang("Attendance Log") }}</h1>
                <p>{{ lang("Browse daily check-in logs across dates and employees.") }}</p>
            </div>
            <div style="display: inline-flex; gap: 8px; flex-wrap: wrap;">
                <a class="btn" href="{{ route('staff.absensi.index', array_filter(['assigned_in' => request('assigned_in')])) }}">
                    <i class="fa-solid fa-calendar-day"></i>
                    {{ lang("Daily Check") }}
                </a>
                <a class="btn-primary" href="{{ route('staff.absensi.logs', request()->query()) }}">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                    {{ lang("Daily Log") }}
                </a>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; margin-bottom: 20px;">
            <div class="card" style="padding: 16px;">
                <div class="date-cell">{{ lang("TOTAL LOGS") }}</div>
                <div style="font-size: 20px; font-weight: 600; margin-top: 6px;">{{ $summary['total_logs'] }}</div>
            </div>
            <div class="card" style="padding: 16px;">
                <div class="date-cell">{{ lang("STAFF CHECKED IN") }}</div>
                <div style="font-size: 20px; font-weight: 600; margin-top: 6px; color: #4ade80;">{{ $summary['unique_staff'] }}</div>
            </div>
            <div class="card" style="padding: 16px;">
                <div class="date-cell">{{ lang("DAYS RECORDED") }}</div>
                <div style="font-size: 20px; font-weight: 600; margin-top: 6px;">{{ $summary['days_recorded'] }}</div>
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
                        <label style="white-space: nowrap">{{ lang("Staff") }}</label>
                        <select name="staff_id" onchange="filter(this)">
                            <option value="">{{ lang("All") }}</option>
                            @foreach ($staffOptions as $staffOption)
                                <option value="{{ $staffOption->id }}" @selected(request('staff_id') == $staffOption->id)>{{ $staffOption->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div style="display: inline-flex; align-items: flex-end; gap: 12px; flex-wrap: wrap;">
                    <div class="form-group form-group-compact" style="margin-bottom: 0;">
                        <label>{{ lang("From") }}</label>
                        <input type="date" name="start_date" value="{{ $startDate?->toDateString() }}" onchange="filter(this)">
                    </div>
                    <div class="form-group form-group-compact" style="margin-bottom: 0;">
                        <label>{{ lang("To") }}</label>
                        <input type="date" name="end_date" value="{{ $endDate?->toDateString() }}" onchange="filter(this)">
                    </div>
                    @if ($hasFilters)
                        <a class="btn" href="{{ route('staff.absensi.logs') }}">
                            {{ lang("Reset") }}
                        </a>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="toolbar">
                    <div class="search">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke-width="2">
                            <circle cx="11" cy="11" r="7" />
                            <path d="m21 21-4.3-4.3" />
                        </svg>
                        <input id="implementSearch-input" placeholder="{{ lang("I'm looking for...") }}">
                    </div>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th style="width: 0">{{ lang("LOG ID") }}</th>
                                <th>{{ lang("DATE") }}</th>
                                <th>{{ lang("CHECK-IN TIME") }}</th>
                                <th>{{ lang("STAFF") }}</th>
                                <th>{{ lang("BRANCH") }}</th>
                                <th style="text-align: right">{{ lang("ACTIONS") }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($logs as $log)
                                <tr>
                                    <td><div class="order-id"><span class="dot"></span>#{{ $log->id }}</div></td>
                                    <td style="white-space: nowrap;">{{ $log->created_at?->format('d M Y') ?? '-' }}</td>
                                    <td class="date-cell" style="white-space: nowrap;">{{ $log->created_at?->format('H:i:s') ?? '-' }}</td>
                                    <td>
                                        @if ($log->staff)
                                            <div class="cashier">
                                                <div class="avatar">{{ strtoupper(substr($log->staff->name, 0, 1)) }}</div>
                                                <div>
                                                    <div>{{ $log->staff->name }}</div>
                                                    <div class="date-cell">#{{ $log->staff->normalizedId() }}</div>
                                                </div>
                                            </div>
                                        @else
                                            <span class="date-cell">-</span>
                                        @endif
                                    </td>
                                    <td>{{ $log->branch?->name ?? '-' }}</td>
                                    <td class="actions">
                                        <a
                                            class="icon-btn primary"
                                            title="{{ lang('View Attendance Photo') }}"
                                            href="{{ asset('storage/'.$log->pict_path) }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                        >
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
                                        @if ($log->created_at)
                                            <a
                                                class="icon-btn edit"
                                                title="{{ lang('Check This Date') }}"
                                                href="{{ route('staff.absensi.index', ['date' => $log->created_at->toDateString()]) }}"
                                            >
                                                <i class="fa-solid fa-calendar-day"></i>
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="date-cell" style="text-align: center">{{ lang("No data.") }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="footer">{{ $logs->links() }}</div>
            </div>
        </div>
    </section>
@endsection
