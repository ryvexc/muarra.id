@extends("layout.admin.main")

@section("content")
    @php
        $isOpen = $shift->isOpen();
    @endphp
    <section>
        <div class="page-header">
            <div>
                <h1>{{ lang("Shift Detail") }}</h1>
                <p>
                    #{{ $shift->normalizedId() }}
                    · {{ $shift->branch?->name ?? '-' }}
                    · {{ $shift->cashier?->name ?? '-' }}
                </p>
            </div>
            <a class="btn" href="{{ route('shift.index') }}">
                <i class="fa-solid fa-arrow-left"></i>
                {{ lang("Back") }}
            </a>
        </div>

        <div class="stock-summary" style="margin-bottom: 20px;">
            <div class="stock-summary-header">
                <div>
                    <h3>{{ lang("Shift Summary") }}</h3>
                    <p>
                        {{ lang("OPENED AT") }}: {{ $shift->created_at?->format('d M Y · H:i') ?? '-' }}
                        ·
                        {{ lang("CLOSED AT") }}: {{ $isOpen ? '-' : ($shift->updated_at?->format('d M Y · H:i') ?? '-') }}
                    </p>
                </div>

                @if ($isOpen)
                    <span class="badge warning" style="padding-left: 12px;">{{ lang("Open") }}</span>
                @else
                    <span class="badge success" style="padding-left: 12px;">{{ lang("Closed") }}</span>
                @endif
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; margin-top: 16px;">
                <div class="card" style="padding: 16px;">
                    <div class="date-cell">{{ lang("TOTAL ORDERS") }}</div>
                    <div style="font-size: 20px; font-weight: 600; margin-top: 6px;">{{ $summary['total_orders'] }}</div>
                </div>
                <div class="card" style="padding: 16px;">
                    <div class="date-cell">{{ lang("TOTAL SALES") }} ({{ lang("Paid") }})</div>
                    <div style="font-size: 20px; font-weight: 600; margin-top: 6px;">{{ App\Support\Currency::format("IDR", $summary['total_sales']) }}</div>
                </div>
                <div class="card" style="padding: 16px;">
                    <div class="date-cell">{{ lang("Cash") }}</div>
                    <div style="font-size: 20px; font-weight: 600; margin-top: 6px;">{{ App\Support\Currency::format("IDR", $summary['cash_total']) }}</div>
                </div>
                <div class="card" style="padding: 16px;">
                    <div class="date-cell">{{ lang("Card") }}</div>
                    <div style="font-size: 20px; font-weight: 600; margin-top: 6px;">{{ App\Support\Currency::format("IDR", $summary['card_total']) }}</div>
                </div>
                <div class="card" style="padding: 16px;">
                    <div class="date-cell">QRIS</div>
                    <div style="font-size: 20px; font-weight: 600; margin-top: 6px;">{{ App\Support\Currency::format("IDR", $summary['qris_total']) }}</div>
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
                            <th style="width: 0">{{ lang("ORDER ID") }}</th>
                            <th style="width: 0">{{ lang("CASHIER") }}</th>
                            <th style="width: 0">{{ lang("CUSTOMER NAME") }}</th>
                            <th>{{ lang("ITEMS") }}</th>
                            <th style="width: 0">{{ lang("PAYMENT TYPE") }}</th>
                            <th style="width: 0">{{ lang("STATUS") }}</th>
                            <th style="width: 0">{{ lang("AUDITED") }}</th>
                            <th style="width: 0">{{ lang("SUBTOTAL") }}</th>
                            <th style="width: 0">{{ lang("DISCOUNT") }}</th>
                            <th style="width: 0">{{ lang("TOTAL") }}</th>
                            <th style="text-align: right; width: 0">{{ lang("DATE") }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($shift->orders as $order)
                            <tr>
                                <td>
                                    <div class="order-id"><span class="dot"></span>#{{ $order->normalizedId() }}</div>
                                </td>
                                <td>
                                    @if ($order->cashier)
                                        <div class="cashier">
                                            <div class="avatar">{{ strtoupper(substr($order->cashier->name, 0, 1)) }}</div>
                                            {{ $order->cashier->name }}
                                        </div>
                                    @else
                                        <span class="date-cell">-</span>
                                    @endif
                                </td>
                                <td>{{ $order->cust_name }}</td>
                                <td>
                                    <ul style="display: flex; flex-direction: column; gap: 4px;">
                                        @foreach ($order->orderItems as $orderItem)
                                            <li style="list-style-type: none">
                                                - {{ $orderItem->quantity }}x {{ $orderItem->product?->name ?? '-' }}
                                                <span class="date-cell">({{ App\Support\Currency::format("IDR", $orderItem->total_price) }})</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </td>

                                <td>
                                    @if ($order->payment_type == "cash")
                                        <span class="badge cash"><span class="dot"></span>{{ lang("Cash") }}</span>
                                    @elseif ($order->payment_type == "card")
                                        <span class="badge card"><span class="dot"></span>{{ lang("Card") }}</span>
                                    @elseif ($order->payment_type == "qris")
                                        <span class="badge qr"><span class="dot"></span>QRIS</span>
                                    @endif
                                </td>

                                <td style="text-align: center;">
                                    @if ($order->payment_status == "cancelled")
                                        <span class="badge danger" style="padding-left: 12px;">{{ lang("Cancelled") }}</span>
                                    @elseif ($order->payment_status == "pending")
                                        <span class="badge warning" style="padding-left: 12px;">{{ lang("Pending") }}</span>
                                    @elseif ($order->payment_status == "paid")
                                        <span class="badge success" style="padding-left: 12px;">{{ lang("Paid") }}</span>
                                    @endif
                                </td>

                                <td style="text-align: center;">
                                    @if ($order->is_audited)
                                        <span class="badge success" style="padding-left: 12px;">{{ lang("Audited") }}</span>
                                    @else
                                        <span class="badge warning" style="padding-left: 12px;">{{ lang("Not Audited") }}</span>
                                    @endif
                                </td>

                                <td>{{ App\Support\Currency::format("IDR", $order->subtotal) }}</td>
                                <td>
                                    @if ($order->discount?->type == "percentage")
                                        -{{ App\Support\Currency::format("IDR", $order->subtotal * $order->discount->value / 100) }}
                                    @elseif ($order->discount?->type == "amount")
                                        -{{ App\Support\Currency::format("IDR", $order->discount->value) }}
                                    @endif
                                </td>
                                <td class="amount">{{ App\Support\Currency::format("IDR", $order->total) }}</td>
                                <td class="date-cell" style="text-align: right">
                                    {{ $order->created_at?->format('d M Y · H:i') ?? '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="date-cell" style="text-align: center">{{ lang("No orders found.") }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
