@extends("layout.admin.main")

@section("content")
    <section>
        <div class="page-header">
            <div>
                <h1>{{ lang("Dashboard") }}</h1>
                <p>{{ lang("Here's what's happening with your business today.") }} · <strong>{{ $periodLabel }}</strong></p>
            </div>
        </div>

        <div style="display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 16px; margin-bottom: 20px;">
            <div style="display: inline-flex; flex-wrap: wrap; gap: 8px;">
                @foreach (['today' => 'Today', 'week' => 'This Week', 'month' => 'This Month', 'year' => 'This Year'] as $key => $label)
                    <a
                        href="{{ route('dashboard.index', ['period' => $key]) }}"
                        class="{{ $period === $key ? 'btn-primary' : 'btn' }}"
                        style="text-decoration: none;"
                    >
                        {{ lang($label) }}
                    </a>
                @endforeach
            </div>

            <form method="GET" action="{{ route('dashboard.index') }}" style="display: inline-flex; align-items: flex-end; flex-wrap: wrap; gap: 12px;">
                <div class="form-group form-group-compact" style="margin: 0;">
                    <label>{{ lang("From") }}</label>
                    <input type="date" name="start_date" value="{{ $startDateInput }}" required>
                </div>

                <div class="form-group form-group-compact" style="margin: 0;">
                    <label>{{ lang("To") }}</label>
                    <input type="date" name="end_date" value="{{ $endDateInput }}" required>
                </div>

                <button type="submit" class="{{ $period === 'custom' ? 'btn-primary' : 'btn' }}">
                    <i class="fa-solid fa-filter"></i>
                    {{ lang("Apply") }}
                </button>
            </form>
        </div>

        <div class="dashboard-summary">
            <div class="summary-card">
                <div class="summary-card-top">
                    <span>{{ lang("Total Revenue") }}</span>
                    <div class="summary-icon revenue">
                        <i class="fa-solid fa-wallet"></i>
                    </div>
                </div>
                <h2>{{ App\Support\Currency::format("IDR", $totalRevenue, 0, ',', '.') }}</h2>
                <div class="summary-footer">
                    <span class="{{ $revenueChange >= 0 ? 'positive' : 'negative' }}">
                        <i class="fa-solid {{ $revenueChange >= 0 ? 'fa-arrow-trend-up' : 'fa-arrow-trend-down' }}"></i>
                        {{ $revenueChange > 0 ? '+' : '' }}{{ $revenueChange }}%
                    </span>
                    <span>{{ lang("vs previous period") }}</span>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-card-top">
                    <span>{{ lang("Gross Profit") }}</span>
                    <div class="summary-icon profit">
                        <i class="fa-solid fa-chart-line"></i>
                    </div>
                </div>
                <h2>{{ App\Support\Currency::format("IDR", $totalGrossRevenue, 0, ',', '.') }}</h2>
                <div class="summary-footer">
                    <span class="{{ $grossRevenueChange >= 0 ? 'positive' : 'negative' }}">
                        <i class="fa-solid {{ $grossRevenueChange >= 0 ? 'fa-arrow-trend-up' : 'fa-arrow-trend-down' }}"></i>
                        {{ $grossRevenueChange > 0 ? '+' : '' }}{{ $grossRevenueChange }}%
                    </span>
                    <span>{{ lang("vs previous period") }}</span>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-card-top">
                    <span>{{ lang("Total Transactions") }}</span>
                    <div class="summary-icon transactions">
                        <i class="fa-solid fa-receipt"></i>
                    </div>
                </div>
                <h2>{{ number_format($totalTransactions) }}</h2>
                <div class="summary-footer">
                    <span class="{{ $transactionChange >= 0 ? 'positive' : 'negative' }}">
                        <i class="fa-solid {{ $transactionChange >= 0 ? 'fa-arrow-trend-up' : 'fa-arrow-trend-down' }}"></i>
                        {{ $transactionChange > 0 ? '+' : '' }}{{ $transactionChange }}%
                    </span>
                    <span>{{ lang("vs previous period") }}</span>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-card-top">
                    <span>{{ lang("Active Cashiers") }}</span>
                    <div class="summary-icon cashiers">
                        <i class="fa-solid fa-users"></i>
                    </div>
                </div>
                <h2>{{ number_format($activeCashiers) }}</h2>
                <div class="summary-footer">
                    <span>{{ lang("Currently active") }}</span>
                </div>
            </div>
        </div>

        <div class="dashboard-main-grid">
            <div class="dashboard-panel revenue-panel">
                <div class="panel-header">
                    <div>
                        <h3>{{ lang("Revenue Overview") }}</h3>
                        <p>{{ $chartSubtitle }}</p>
                    </div>
                    <span class="panel-period">{{ $chartPeriodLabel }}</span>
                </div>

                <div class="revenue-chart">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>

            <div class="dashboard-panel">
                <div class="panel-header">
                    <div>
                        <h3>{{ lang("Payment Methods") }}</h3>
                        <p>{{ lang("Transaction distribution") }}</p>
                    </div>
                </div>

                <div class="payment-chart-wrapper">
                    <div class="payment-chart">
                        <canvas id="paymentChart"></canvas>
                    </div>
                    <div class="payment-legend">
                        <div>
                            <span class="legend-dot cash"></span>
                            <span>{{ lang("Cash") }}</span>
                            <strong>{{ $paymentPercentages['cash'] }}%</strong>
                        </div>
                        <div>
                            <span class="legend-dot card"></span>
                            <span>{{ lang("Card") }}</span>
                            <strong>{{ $paymentPercentages['card'] }}%</strong>
                        </div>
                        <div>
                            <span class="legend-dot qris"></span>
                            <span>QRIS</span>
                            <strong>{{ $paymentPercentages['qris'] }}%</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="dashboard-secondary-grid">
            <div class="dashboard-panel">
                <div class="panel-header">
                    <div>
                        <h3>{{ lang("Best Selling Products") }}</h3>
                        <p>{{ lang("Top products by quantity sold") }}</p>
                    </div>
                    <a href="{{ route('product.index') }}">{{ lang("View Products") }}</a>
                </div>

                <div class="table-wrap">
                    <table class="dashboard-table">
                        <thead>
                            <tr>
                                <th>{{ lang("Product") }}</th>
                                <th>{{ lang("Sold") }}</th>
                                <th>{{ lang("Revenue") }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($bestSellingProducts as $product)
                                <tr>
                                    <td>{{ $product->name }}</td>
                                    <td>{{ number_format($product->total_sold) }}</td>
                                    <td>Rp {{ number_format($product->total_revenue, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="empty-state">
                                        {{ lang("No product data available") }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="dashboard-panel">
                <div class="panel-header">
                    <div>
                        <h3>{{ lang("Low Stock Alerts") }}</h3>
                        <p>{{ lang("Products that need restocking") }}</p>
                    </div>
                    <a href="{{ route('stock.index') }}">{{ lang("View Stocks") }}</a>
                </div>

                <div class="low-stock-list">
                    @forelse($lowStockItems as $item)
                        <div class="low-stock-item">
                            <div>
                                <strong>{{ $item->ingredient->name }}</strong>
                                <span>{{ $item->branch->name ?? lang('Unknown Branch') }}</span>
                            </div>
                            <strong>{{ $item->stock }} {{ lang("left") }}</strong>
                        </div>
                    @empty
                        <div class="empty-state">
                            <i class="fa-solid fa-box-open"></i>
                            <span>{{ lang("No stock alerts") }}</span>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="dashboard-panel recent-transactions">
            <div class="panel-header">
                <div>
                    <h3>{{ lang("Recent Transactions") }}</h3>
                    <p>{{ lang("Latest completed transactions") }}</p>
                </div>
                <a href="{{ route('order.index') }}">{{ lang("View All Orders") }}</a>
            </div>

            <div class="table-wrap">
                <table class="dashboard-table">
                    <thead>
                        <tr>
                            <th>{{ lang("Order ID") }}</th>
                            <th>{{ lang("Cashier") }}</th>
                            <th>{{ lang("Payment") }}</th>
                            <th>{{ lang("Total") }}</th>
                            <th>{{ lang("Date") }}</th>
                            <th>{{ lang("Status") }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentTransactions as $order)
                            <tr>
                                <td>{{ $order->normalized_id ?? $order->id }}</td>
                                <td>{{ $order->cashier->name ?? lang('Unknown') }}</td>
                                <td>{{ strtoupper($order->payment_type) }}</td>
                                <td>Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                                <td>{{ $order->created_at->format('d M Y, H:i') }}</td>
                                <td>{{ ucfirst($order->payment_status) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="empty-state">
                                    {{ lang("No transactions available") }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection

@section("script")
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const revenueCtx = document.getElementById('revenueChart');

        new Chart(revenueCtx, {
            type: 'line',
            data: {
                labels: @json($revenueLabels),
                datasets: [{
                    label: @json(lang("Revenue")),
                    data: @json($revenueValues),
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59,130,246,.12)',
                    borderWidth: 2,
                    tension: 0.4,
                    fill: true,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    pointBackgroundColor: '#3b82f6'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: '#171a21',
                        titleColor: '#fff',
                        bodyColor: '#cbd5e1',
                        borderColor: 'rgba(255,255,255,.1)',
                        borderWidth: 1,
                        callbacks: {
                            label: function(context) {
                                return 'Rp ' + new Intl.NumberFormat('id-ID').format(context.raw);
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: '#7f8a9a',
                            callback: function(value) {
                                return 'Rp ' + new Intl.NumberFormat('id-ID', {
                                    notation: 'compact'
                                }).format(value);
                            }
                        },
                        grid: {
                            color: 'rgba(255,255,255,.06)',
                            drawBorder: false
                        }
                    },
                    x: {
                        ticks: {
                            color: '#7f8a9a'
                        },
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });

        const paymentCtx = document.getElementById('paymentChart');

        new Chart(paymentCtx, {
            type: 'doughnut',
            data: {
                labels: [
                    @json(lang("Cash")),
                    @json(lang("Card")),
                    "QRIS"
                ],
                datasets: [{
                    data: @json(array_values($paymentMethods)),
                    backgroundColor: ['#3b82f6', '#22c55e', '#a855f7'],
                    borderWidth: 0,
                    hoverOffset: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '72%',
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: '#171a21',
                        titleColor: '#fff',
                        bodyColor: '#cbd5e1',
                        callbacks: {
                            label: function(context) {
                                return context.label + ': ' + context.raw + ' ' + @json(lang("transactions"));
                            }
                        }
                    }
                }
            }
        });
    </script>
@endsection
