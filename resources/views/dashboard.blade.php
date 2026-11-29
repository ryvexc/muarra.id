
@extends("layout.admin.main")

@section("content")
    <section>
        <div class="page-header">
            <div>
                <h1>Dashboard</h1>
                <p>Here's what's happening with your business today.</p>
            </div>

            {{-- <div class="header-actions">
                <select class="form-control" id="dashboardPeriod">
                    <option value="today">Today</option>
                    <option value="week">This Week</option>
                    <option value="month" selected>This Month</option>
                    <option value="year">This Year</option>
                </select>
            </div> --}}
        </div>

        <div class="dashboard-summary">
            <div class="summary-card">
                <div class="summary-card-top">
                    <span>Total Revenue</span>
                    <div class="summary-icon revenue">
                        <i class="fa-solid fa-wallet"></i>
                    </div>
                </div>
                <h2>{{ App\Support\Currency::format("IDR", $totalRevenue, 0, ',', '.') }}</h2>
                <div class="summary-footer">
                    <span class="positive">
                        <i class="fa-solid fa-arrow-trend-up"></i>
                        0%
                    </span>
                    <span>vs previous period</span>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-card-top">
                    <span>Gross Profit</span>
                    <div class="summary-icon profit">
                        <i class="fa-solid fa-chart-line"></i>
                    </div>
                </div>
                <h2>{{ App\Support\Currency::format("IDR", $totalGrossRevenue, 0, ',', '.') }}</h2>
                <div class="summary-footer">
                    <span class="positive">
                        <i class="fa-solid fa-arrow-trend-up"></i>
                        0%
                    </span>
                    <span>vs previous period</span>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-card-top">
                    <span>Total Transactions</span>
                    <div class="summary-icon transactions">
                        <i class="fa-solid fa-receipt"></i>
                    </div>
                </div>
                <h2>{{ number_format($totalTransactions) }}</h2>
                <div class="summary-footer">
                    <span class="positive">
                        <i class="fa-solid fa-arrow-trend-up"></i>
                        0%
                    </span>
                    <span>vs previous period</span>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-card-top">
                    <span>Active Cashiers</span>
                    <div class="summary-icon cashiers">
                        <i class="fa-solid fa-users"></i>
                    </div>
                </div>
                <h2>{{ number_format($activeCashiers) }}</h2>
                <div class="summary-footer">
                    <span>Currently active</span>
                </div>
            </div>
        </div>

        <div class="dashboard-main-grid">
            <div class="dashboard-panel revenue-panel">
                <div class="panel-header">
                    <div>
                        <h3>Revenue Overview</h3>
                        <p>Revenue performance over the last 7 days</p>
                    </div>
                    <span class="panel-period">Last 7 Days</span>
                </div>

                <div class="revenue-chart">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>

            <div class="dashboard-panel">
                <div class="panel-header">
                    <div>
                        <h3>Payment Methods</h3>
                        <p>Transaction distribution</p>
                    </div>
                </div>

                <div class="payment-chart-wrapper">
                    <div class="payment-chart">
                        <canvas id="paymentChart"></canvas>
                    </div>
                    <div class="payment-legend">
                        <div>
                            <span class="legend-dot cash"></span>
                            <span>Cash</span>
                            <strong>{{ $paymentPercentages['cash'] }}%</strong>
                        </div>
                        <div>
                            <span class="legend-dot card"></span>
                            <span>Card</span>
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
                        <h3>Best Selling Products</h3>
                        <p>Top products by quantity sold</p>
                    </div>
                    <a href="{{ route('product.index') }}">View Products</a>
                </div>

                <div class="table-wrap">
                    <table class="dashboard-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Sold</th>
                                <th>Revenue</th>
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
                                        No product data available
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
                        <h3>Low Stock Alerts</h3>
                        <p>Products that need restocking</p>
                    </div>
                    <a href="{{ route('stock.index') }}">View Stocks</a>
                </div>

                <div class="low-stock-list">
                    @forelse($lowStockItems as $item)
                        <div class="low-stock-item">
                            <div>
                                <strong>{{ $item->ingredient->name }}</strong>
                                <span>{{ $item->branch->name ?? 'Unknown Branch' }}</span>
                            </div>
                            <strong>{{ $item->stock }} left</strong>
                        </div>
                    @empty
                        <div class="empty-state">
                            <i class="fa-solid fa-box-open"></i>
                            <span>No stock alerts</span>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="dashboard-panel recent-transactions">
            <div class="panel-header">
                <div>
                    <h3>Recent Transactions</h3>
                    <p>Latest completed transactions</p>
                </div>
                <a href="{{ route('order.index') }}">View All Orders</a>
            </div>

            <div class="table-wrap">
                <table class="dashboard-table">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Cashier</th>
                            <th>Payment</th>
                            <th>Total</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentTransactions as $order)
                            <tr>
                                <td>{{ $order->normalized_id ?? $order->id }}</td>
                                <td>{{ $order->cashier->name ?? 'Unknown' }}</td>
                                <td>{{ strtoupper($order->payment_type) }}</td>
                                <td>Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                                <td>{{ $order->created_at->format('d M Y, H:i') }}</td>
                                <td>{{ ucfirst($order->payment_status) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="empty-state">
                                    No transactions available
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
                    label: 'Revenue',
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
                labels: ['Cash', 'Card', 'QRIS'],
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
                                return context.label + ': ' + context.raw + ' transactions';
                            }
                        }
                    }
                }
            }
        });
    </script>
@endsection
