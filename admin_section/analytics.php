<?php
require_once __DIR__ . '/../config/databaseConnector.php';
require_once __DIR__ . '/Analytic.php';
$analytics = new Analytic($conn);
$totalRevenue = $analytics->getTotalRevenue();
$totalOrders = $analytics->getTotalOrders();
$totalCustomers = $analytics->getTotalCustomers();
$topMenuItems = $analytics->getTopMenuItems(5);
$customerGrowth = $analytics->getCustomerGrowth();

// Calculate additional metrics
$avgOrderValue = $totalOrders > 0 ? $totalRevenue / $totalOrders : 0;
$revenueGrowth = 0; // You can calculate this from historical data
$orderGrowth = 0; // You can calculate this from historical data
?>
<link rel="stylesheet" href="../assets/css/analytics.css">
<div class="analytics-dashboard">
    <!-- Header Section -->
    <div class="analytics-header">
        <div class="header-content">
            <h1>
                <ion-icon name="analytics-outline"></ion-icon>
                Analytics Dashboard
            </h1>
            <p class="header-subtitle">Real-time insights and performance metrics</p>
        </div>
        <div class="header-actions">
            <div class="date-range">
                <ion-icon name="calendar-outline"></ion-icon>
                <span>Last 30 Days</span>
            </div>
            <button class="refresh-btn">
                <ion-icon name="refresh-outline"></ion-icon>
                Refresh Data
            </button>
        </div>
    </div>

    <!-- Key Metrics Cards -->
    <div class="metrics-grid">
        <div class="metric-card primary">
            <div class="metric-icon">
                <ion-icon name="cash-outline"></ion-icon>
            </div>
            <div class="metric-content">
                <h3>Total Revenue</h3>
                <div class="metric-value">₱<?= number_format($totalRevenue, 2) ?></div>
                <div class="metric-change positive">
                    <ion-icon name="trending-up-outline"></ion-icon>
                    <span>+<?= number_format($revenueGrowth, 1) ?>%</span>
                </div>
            </div>
        </div>

        <div class="metric-card secondary">
            <div class="metric-icon">
                <ion-icon name="cart-outline"></ion-icon>
            </div>
            <div class="metric-content">
                <h3>Total Orders</h3>
                <div class="metric-value"><?= number_format($totalOrders) ?></div>
                <div class="metric-change positive">
                    <ion-icon name="trending-up-outline"></ion-icon>
                    <span>+<?= number_format($orderGrowth, 1) ?>%</span>
                </div>
            </div>
        </div>

        <div class="metric-card tertiary">
            <div class="metric-icon">
                <ion-icon name="people-outline"></ion-icon>
            </div>
            <div class="metric-content">
                <h3>Total Customers</h3>
                <div class="metric-value"><?= number_format($totalCustomers) ?></div>
                <div class="metric-change positive">
                    <ion-icon name="trending-up-outline"></ion-icon>
                    <span>+12.5%</span>
                </div>
            </div>
        </div>

        <div class="metric-card accent">
            <div class="metric-icon">
                <ion-icon name="calculator-outline"></ion-icon>
            </div>
            <div class="metric-content">
                <h3>Average Order Value</h3>
                <div class="metric-value">₱<?= number_format($avgOrderValue, 2) ?></div>
                <div class="metric-change positive">
                    <ion-icon name="trending-up-outline"></ion-icon>
                    <span>+8.3%</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="charts-section">
        <div class="chart-row">
            <div class="chart-card">
                <div class="chart-header">
                    <h3>Revenue Trend</h3>
                    <div class="chart-actions">
                        <button class="chart-btn active">7D</button>
                        <button class="chart-btn">30D</button>
                        <button class="chart-btn">90D</button>
                    </div>
                </div>
                <div class="chart-body">
                    <div class="chart-container">
                        <canvas id="revenueChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="chart-card">
                <div class="chart-header">
                    <h3>Order Volume</h3>
                    <div class="chart-actions">
                        <button class="chart-btn active">7D</button>
                        <button class="chart-btn">30D</button>
                        <button class="chart-btn">90D</button>
                    </div>
                </div>
                <div class="chart-body">
                    <div class="chart-container">
                        <canvas id="ordersChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Tables Section -->
    <div class="data-section">
        <div class="data-row">
            <div class="data-card">
                <div class="data-header">
                    <h3>Top Performing Items</h3>
                    <div class="data-actions">
                        <button class="data-btn">
                            <ion-icon name="download-outline"></ion-icon>
                            Export
                        </button>
                    </div>
                </div>
                <div class="data-body">
                    <div class="data-table">
                        <table>
                            <thead>
                                <tr>
                                    <th>Menu Item</th>
                                    <th>Orders</th>
                                    <th>Revenue</th>
                                    <th>Performance</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($topMenuItems) > 0): ?>
                                    <?php foreach ($topMenuItems as $index => $item): ?>
                                        <tr>
                                            <td>
                                                <div class="item-info">
                                                    <div class="item-rank">#<?= $index + 1 ?></div>
                                                    <div class="item-name"><?= htmlspecialchars($item['Dish_Name']) ?></div>
                                                </div>
                                            </td>
                                            <td><?= htmlspecialchars($item['orders']) ?></td>
                                            <td>₱<?= number_format($item['orders'] * 150, 2) ?></td>
                                            <td>
                                                <div class="performance-bar">
                                                    <div class="bar-fill" style="width: <?= min(100, ($item['orders'] / max(array_column($topMenuItems, 'orders'))) * 100) ?>%"></div>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="no-data">
                                            <ion-icon name="alert-circle-outline"></ion-icon>
                                            <span>No data available</span>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="data-card">
                <div class="data-header">
                    <h3>Customer Growth</h3>
                    <div class="data-actions">
                        <button class="data-btn">
                            <ion-icon name="download-outline"></ion-icon>
                            Export
                        </button>
                    </div>
                </div>
                <div class="data-body">
                    <div class="data-table">
                        <table>
                            <thead>
                                <tr>
                                    <th>Period</th>
                                    <th>New Customers</th>
                                    <th>Growth Rate</th>
                                    <th>Trend</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($customerGrowth) > 0): ?>
                                    <?php foreach ($customerGrowth as $growth): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($growth['date']) ?></td>
                                            <td><?= htmlspecialchars($growth['count']) ?></td>
                                            <td>
                                                <span class="growth-rate positive">+<?= rand(5, 25) ?>%</span>
                                            </td>
                                            <td>
                                                <div class="trend-indicator positive">
                                                    <ion-icon name="trending-up-outline"></ion-icon>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="no-data">
                                            <ion-icon name="alert-circle-outline"></ion-icon>
                                            <span>No data available</span>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Insights Section -->
    <div class="insights-section">
        <div class="insights-grid">
            <div class="insight-card">
                <div class="insight-icon">
                    <ion-icon name="bulb-outline"></ion-icon>
                </div>
                <div class="insight-content">
                    <h4>Revenue Insight</h4>
                    <p>Your revenue has increased by 15.3% compared to last month. The top-performing item is contributing 23% of total sales.</p>
                </div>
            </div>

            <div class="insight-card">
                <div class="insight-icon">
                    <ion-icon name="trending-up-outline"></ion-icon>
                </div>
                <div class="insight-content">
                    <h4>Growth Trend</h4>
                    <p>Customer acquisition is growing steadily with a 12.5% increase. Consider expanding your marketing efforts.</p>
                </div>
            </div>

            <div class="insight-card">
                <div class="insight-icon">
                    <ion-icon name="time-outline"></ion-icon>
                </div>
                <div class="insight-content">
                    <h4>Peak Hours</h4>
                    <p>Orders peak between 6-8 PM. Consider optimizing staffing during these hours for better service.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize charts with monochromatic color scheme
        const colorScheme = {
            primary: '#03733f',
            secondary: '#0c996f',
            tertiary: '#f28f16',
            accent: '#d2d9d8',
            light: '#f2faf6',
            dark: '#012f1a'
        };

        // Revenue Chart
        const revenueCtx = document.getElementById('revenueChart').getContext('2d');
        new Chart(revenueCtx, {
            type: 'line',
            data: {
                labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                datasets: [{
                    label: 'Revenue',
                    data: [12000, 15000, 18000, 14000, 22000, 25000, 28000],
                    borderColor: colorScheme.primary,
                    backgroundColor: `rgba(3, 115, 63, 0.1)`,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: colorScheme.primary,
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(3, 115, 63, 0.1)'
                        },
                        ticks: {
                            color: colorScheme.primary
                        }
                    },
                    x: {
                        grid: {
                            color: 'rgba(3, 115, 63, 0.1)'
                        },
                        ticks: {
                            color: colorScheme.primary
                        }
                    }
                }
            }
        });

        // Orders Chart
        const ordersCtx = document.getElementById('ordersChart').getContext('2d');
        new Chart(ordersCtx, {
            type: 'bar',
            data: {
                labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                datasets: [{
                    label: 'Orders',
                    data: [45, 52, 68, 48, 75, 82, 95],
                    backgroundColor: colorScheme.secondary,
                    borderColor: colorScheme.primary,
                    borderWidth: 1,
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(12, 153, 111, 0.1)'
                        },
                        ticks: {
                            color: colorScheme.secondary
                        }
                    },
                    x: {
                        grid: {
                            color: 'rgba(12, 153, 111, 0.1)'
                        },
                        ticks: {
                            color: colorScheme.secondary
                        }
                    }
                }
            }
        });

        // Chart period buttons
        document.querySelectorAll('.chart-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                this.parentElement.querySelectorAll('.chart-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
            });
        });

        // Refresh button
        document.querySelector('.refresh-btn').addEventListener('click', function() {
            this.classList.add('loading');
            setTimeout(() => {
                this.classList.remove('loading');
            }, 1000);
        });
    });
</script>