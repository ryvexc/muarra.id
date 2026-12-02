@extends("layout.admin.main")

@section("content")
    <section>
        <div class="page-header">
            <div>
                <h1>{{ lang("Orders") }}</h1>
                <p>{{ lang("Manage all orders in one place.") }}</p>
            </div>
        </div>
        <div>
            <div style="display: flex; justify-content: space-between; width: 100%">
                <div style="display: inline-flex; gap:16px; margin-bottom: 20px;">
                    <div class="form-group form-group-compact" style="width: 100%">
                        <label style="white-space: nowrap">{{ lang("Per Page") }}</label>
                        <select name="per_page" required onchange="filter(this)">
                            @foreach ([10, 25, 50, 100, "All"] as $per_page_value)
                                <option value="{{ $per_page_value }}" @selected(request('per_page') == $per_page_value)>{{ $per_page_value == "All" ? lang("All") : $per_page_value }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group form-group-compact" style="width: 100%">
                        <label style="white-space: nowrap">{{ lang("Branch") }}</label>
                        <select name="branch_id" required onchange="filter(this)">
                            <option value="" selected>{{ lang("All") }}</option>
                            @foreach ($branches as $branch)
                                <option value="{{ $branch->id }}" @selected(request('branch_id') == $branch->id)>{{ $branch->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group form-group-compact" style="width: 100%">
                        <label style="white-space: nowrap">{{ lang("Cashier") }}</label>
                        <select name="cashier_id" required onchange="filter(this)">
                            <option value="" selected>{{ lang("All") }}</option>
                            @foreach ($cashiers as $cashier)
                                <option value="{{ $cashier->id }}" @selected(request('cashier_id') == $cashier->id)>{{ $cashier->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group form-group-compact" style="width: 100%">
                        <label style="white-space: nowrap">{{ lang("Payment Type") }}</label>
                        <select name="payment_type" required onchange="filter(this)">
                            <option value="" selected>{{ lang("All") }}</option>
                            @foreach (["Card", "Cash", "Qris"] as $payment_type)
                                <option value="{{ strtolower($payment_type) }}" @selected(request('payment_type') == strtolower($payment_type))>{{ lang($payment_type) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group form-group-compact" style="width: 100%">
                        <label style="white-space: nowrap">{{ lang("Payment Status") }}</label>
                        <select name="payment_status" required onchange="filter(this)">
                            <option value="" selected>{{ lang("All") }}</option>
                            @foreach (["Cancelled", "Pending", "Paid"] as $payment_status)
                                <option value="{{ strtolower($payment_status) }}" @selected(request('payment_status') == strtolower($payment_status))>{{ lang($payment_status) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div style="display: inline-flex; gap: 20px;">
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
                    <div class="toolbar-right">
                        <button class="btn-success" onclick="window.location.href = '{{ route('order.export', request()->query()) }}'">
                            <i class="fa-solid fa-file-excel"></i>
                        </button>
                    </div>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th style="width: 0">{{ lang("ORDER ID") }}</th>
                                <th style="width: 0">{{ lang("BRANCH") }}</th>
                                <th style="width: 0">{{ lang("CASHIER") }}</th>
                                <th style="width: 0">{{ lang("CUSTOMER NAME") }}</th>
                                <th>{{ lang("ITEMS") }}</th>
                                <th style="width: 0">{{ lang("PAYMENT TYPE") }}</th>
                                <th style="width: 0">{{ lang("STATUS") }}</th>
                                <th style="width: 0">{{ lang("SUBTOTAL") }}</th>
                                <th style="width: 0">{{ lang("DISCOUNT") }}</th>
                                <th style="width: 0">{{ lang("TOTAL") }}</th>
                                <th style="text-align: right; width: 0">{{ lang("DATE") }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($orders as $order)
                                <tr>
                                    <td><div class="order-id"><span class="dot"></span>#{{ $order->normalizedId() }}</div></td>
                                    <td>{{ $order->branch->name }}</td>
                                    <td>
                                        <div class="cashier">
                                            <div class="avatar">{{ $order->cashier->name[0] }}</div>{{ $order->cashier->name }}
                                        </div>
                                    </td>
                                    <td>{{ $order->cust_name }}</td>
                                    <td>
                                        <ul style="display: flex; flex-direction: column; gap: 4px;">
                                            @foreach ($order->orderItems as $orderItem)
                                                <li style="list-style-type: none">
                                                    - {{ $orderItem->quantity }}x {{ $orderItem->product->name }}
                                                    <span class="date-cell">({{ App\Support\Currency::format("IDR", $orderItem->total_price) }})</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </td>

                                    @if ($order->payment_type == "cash")
                                        <td><span class="badge cash"><span class="dot"></span>{{ lang("Cash") }}</span></td>
                                    @elseif($order->payment_type == "card")
                                        <td><span class="badge card"><span class="dot"></span>{{ lang("Card") }}</span></td>
                                    @elseif($order->payment_type == "qris")
                                        <td><span class="badge qr"><span class="dot"></span>QRIS</span></td>
                                    @endif

                                    @if ($order->payment_status == "cancelled")
                                        <td style="text-align: center;"><span class="badge danger" style="padding-left: 12px;">{{ lang("Cancelled") }}</span></td>
                                    @elseif($order->payment_status == "pending")
                                        <td style="text-align: center;"><span class="badge warning" style="padding-left: 12px;">{{ lang("Pending") }}</span></td>
                                    @elseif($order->payment_status == "paid")
                                        <td style="text-align: center;"><span class="badge success" style="padding-left: 12px;">{{ lang("Paid") }}</span></td>
                                    @endif

                                    <td>{{ App\Support\Currency::format("IDR", $order->subtotal) }}</td>
                                    @if($order->discount?->type == "percentage")
                                        <td>-{{ App\Support\Currency::format("IDR", $order->subtotal * $order->discount->value/100) ?? "" }}</td>
                                    @elseif($order->discount?->type == "amount")
                                        <td>-{{ App\Support\Currency::format("IDR", $order->discount->value) ?? "" }}</td>
                                    @else
                                        <td></td>
                                    @endif
                                    <td class="amount">{{ App\Support\Currency::format("IDR", $order->total) }}</td>
                                    <td class="date-cell" style="text-align: right">{{ Carbon\Carbon::parse($order->created_at)->format('d M Y · H:i') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="11" class="date-cell" style="text-align:center">{{ lang("No orders found.") }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="footer">{{ $orders->links() }}</div>
            </div>
        </div>
    </section>
@endsection
