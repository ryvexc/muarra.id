@extends("layout.admin.main")

@section("content")
    <section>
        <div class="page-header">
            <div>
                <h1>{{ lang("Shifts") }}</h1>
                <p>{{ lang("Manage all shifts and their linked orders.") }}</p>
            </div>
        </div>
        <div>
            <div style="display: flex; justify-content: space-between; width: 100%; flex-wrap: wrap; gap: 16px;">
                <div style="display: inline-flex; gap: 16px; margin-bottom: 20px;">
                    <div class="form-group form-group-compact" style="width: 100%">
                        <label style="white-space: nowrap">{{ lang("Per Page") }}</label>
                        <select name="per_page" onchange="filter(this)">
                            @foreach ([10, 25, 50, 100, "All"] as $per_page_value)
                                <option value="{{ $per_page_value }}" @selected(request('per_page') == $per_page_value)>
                                    {{ $per_page_value == "All" ? lang("All") : $per_page_value }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group form-group-compact" style="width: 100%">
                        <label style="white-space: nowrap">{{ lang("Branch") }}</label>
                        <select name="branch_id" onchange="filter(this)">
                            <option value="" selected>{{ lang("All") }}</option>
                            @foreach ($branches as $branch)
                                <option value="{{ $branch->id }}" @selected(request('branch_id') == $branch->id)>
                                    {{ $branch->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group form-group-compact" style="width: 100%">
                        <label style="white-space: nowrap">{{ lang("Cashier") }}</label>
                        <select name="cashier_id" onchange="filter(this)">
                            <option value="" selected>{{ lang("All") }}</option>
                            @foreach ($cashiers as $cashier)
                                <option value="{{ $cashier->id }}" @selected(request('cashier_id') == $cashier->id)>
                                    {{ $cashier->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group form-group-compact" style="width: 100%">
                        <label style="white-space: nowrap">{{ lang("Status") }}</label>
                        <select name="status" onchange="filter(this)">
                            <option value="" selected>{{ lang("All") }}</option>
                            <option value="open" @selected(request('status') == 'open')>{{ lang("Open") }}</option>
                            <option value="closed" @selected(request('status') == 'closed')>{{ lang("Closed") }}</option>
                        </select>
                    </div>
                </div>

                <div style="display: inline-flex; gap: 20px; margin-bottom: 20px;">
                    <div class="form-group form-group-compact" style="width: 100%">
                        <label>{{ lang("From") }}</label>
                        <input type="date" name="start_date" value="{{ request('start_date') }}" onchange="filter(this)">
                    </div>
                    <div class="form-group form-group-compact" style="width: 100%">
                        <label>{{ lang("To") }}</label>
                        <input type="date" name="end_date" value="{{ request('end_date') }}" onchange="filter(this)">
                    </div>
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
                                <th style="width: 0">{{ lang("SHIFT ID") }}</th>
                                <th style="width: 0">{{ lang("BRANCH") }}</th>
                                <th style="width: 0">{{ lang("CASHIER") }}</th>
                                <th style="width: 0">{{ lang("STATUS") }}</th>
                                <th>{{ lang("ORDERS") }}</th>
                                <th style="width: 0; text-align: center">{{ lang("TOTAL ORDERS") }}</th>
                                <th style="width: 0">{{ lang("TOTAL SALES") }}</th>
                                <th style="width: 0">{{ lang("OPENED AT") }}</th>
                                <th style="width: 0">{{ lang("CLOSED AT") }}</th>
                                <th style="width: 0; text-align: right">{{ lang("ACTIONS") }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($shifts as $shift)
                                @php
                                    $isOpen = $shift->isOpen();
                                    $paidTotal = $shift->orders->where('payment_status', 'paid')->sum('total');
                                    $previewOrders = $shift->orders->take(5);
                                    $remainingOrders = $shift->orders_count - $previewOrders->count();
                                @endphp
                                <tr>
                                    <td>
                                        <div class="order-id">
                                            <span class="dot {{ $isOpen ? 'dot-warning' : 'dot-success' }}"></span>
                                            #{{ $shift->normalizedId() }}
                                        </div>
                                    </td>
                                    <td>{{ $shift->branch?->name ?? '-' }}</td>
                                    <td>
                                        @if ($shift->cashier)
                                            <div class="cashier">
                                                <div class="avatar">{{ strtoupper(substr($shift->cashier->name, 0, 1)) }}</div>
                                                {{ $shift->cashier->name }}
                                            </div>
                                        @else
                                            <span class="date-cell">-</span>
                                        @endif
                                    </td>
                                    <td style="text-align: center;">
                                        @if ($isOpen)
                                            <span class="badge warning" style="padding-left: 12px;">{{ lang("Open") }}</span>
                                        @else
                                            <span class="badge success" style="padding-left: 12px;">{{ lang("Closed") }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($previewOrders->isNotEmpty())
                                            <ul style="display: flex; flex-direction: column; gap: 4px; padding-left: 0; margin: 0;">
                                                @foreach ($previewOrders as $order)
                                                    <li style="list-style-type: none; white-space: nowrap;">
                                                        <span class="order-id" style="display: inline;">#{{ $order->normalizedId() }}</span>
                                                        @if ($order->cust_name)
                                                            <span>· {{ $order->cust_name }}</span>
                                                        @endif
                                                        <span class="date-cell">
                                                            ({{ strtoupper($order->payment_type) }} · {{ App\Support\Currency::format("IDR", $order->total) }})
                                                        </span>
                                                        @if ($order->payment_status === 'cancelled')
                                                            <span class="badge danger" style="padding: 2px 6px; font-size: 11px;">{{ lang("Cancelled") }}</span>
                                                        @elseif ($order->payment_status === 'pending')
                                                            <span class="badge warning" style="padding: 2px 6px; font-size: 11px;">{{ lang("Pending") }}</span>
                                                        @endif
                                                    </li>
                                                @endforeach
                                            </ul>
                                            @if ($remainingOrders > 0)
                                                <a href="{{ route('shift.view', $shift->id) }}" class="date-cell" style="display: inline-block; margin-top: 6px; text-decoration: underline;">
                                                    +{{ $remainingOrders }} {{ lang("more orders") }}
                                                </a>
                                            @endif
                                        @else
                                            <span class="date-cell">
                                                {{ $isOpen ? lang("Shift not closed yet") : '-' }}
                                            </span>
                                        @endif
                                    </td>
                                    <td style="text-align: center;">{{ $shift->orders_count }}</td>
                                    <td class="amount">{{ App\Support\Currency::format("IDR", $paidTotal) }}</td>
                                    <td class="date-cell" style="white-space: nowrap;">
                                        {{ $shift->created_at?->format('d M Y · H:i') ?? '-' }}
                                    </td>
                                    <td class="date-cell" style="white-space: nowrap;">
                                        {{ $isOpen ? '-' : ($shift->updated_at?->format('d M Y · H:i') ?? '-') }}
                                    </td>
                                    <td class="actions" style="text-align: right;">
                                        <a class="icon-btn primary" title="{{ lang('View Detail') }}" href="{{ route('shift.view', $shift->id) }}">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="date-cell" style="text-align: center;">{{ lang("No shifts found.") }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="footer">{{ $shifts->links() }}</div>
            </div>
        </div>
    </section>
@endsection
