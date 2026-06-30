@extends('admin.layout')

@section('content')
<div class="dashboard-container">
    <h1 class="page-title">Dashboard</h1>
    
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">📦</div>
            <div class="stat-info">
                <div class="stat-label">Categories</div>
                <div class="stat-value">{{ $categories }}</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">🏷️</div>
            <div class="stat-info">
                <div class="stat-label">Products</div>
                <div class="stat-value">{{ $products }}</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">📋</div>
            <div class="stat-info">
                <div class="stat-label">Orders</div>
                <div class="stat-value">{{ $orders }}</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">👥</div>
            <div class="stat-info">
                <div class="stat-label">Users</div>
                <div class="stat-value">{{ $users }}</div>
            </div>
        </div>
        <div class="stat-card sales-card">
            <div class="stat-icon">💰</div>
            <div class="stat-info">
                <div class="stat-label">Total Sales</div>
                <div class="stat-value">${{ number_format($sales, 2) }}</div>
            </div>
        </div>
    </div>

    <div class="card chart-card">
        <div class="chart-header">
            <h2>Orders & Sales Overview</h2>
            <div class="chart-tabs">
                <button class="tab-btn active" data-period="weekly">Weekly</button>
                <button class="tab-btn" data-period="monthly">Monthly</button>
                <button class="tab-btn" data-period="yearly">Yearly</button>
            </div>
        </div>
        
        <div class="chart-content">
            <div class="chart-legend">
                <div class="legend-item">
                    <span class="legend-color orders-color"></span>
                    <span>Orders</span>
                </div>
                <div class="legend-item">
                    <span class="legend-color sales-color"></span>
                    <span>Sales ($)</span>
                </div>
            </div>

            <div class="combined-chart">
                <div class="chart-section">
                    <h3>Orders Count</h3>
                    <div class="bar-chart" id="ordersChart">
                        <div class="chart-bar">
                            <div class="bar orders-bar" style="height: 100%"></div>
                            <span class="bar-label">0</span>
                        </div>
                    </div>
                </div>

                <div class="chart-section">
                    <h3>Sales Revenue</h3>
                    <div class="bar-chart" id="salesChart">
                        <div class="chart-bar">
                            <div class="bar sales-bar" style="height: 100%"></div>
                            <span class="bar-label">$0</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="chart-labels" id="chartLabels">
                <span class="date-label">Loading...</span>
            </div>
        </div>
    </div>

    <div class="card">
        <h2>Order Status Distribution</h2>
        <div class="status-chart">
            <div class="status-bar pending">
                <div class="bar" style="width: {{ $orders > 0 ? ($statusStats['pending'] / $orders * 100) : 0 }}%"></div>
                <span class="label">Pending ({{ $statusStats['pending'] }})</span>
            </div>
            <div class="status-bar completed">
                <div class="bar" style="width: {{ $orders > 0 ? ($statusStats['completed'] / $orders * 100) : 0 }}%"></div>
                <span class="label">Completed ({{ $statusStats['completed'] }})</span>
            </div>
            <div class="status-bar cancelled">
                <div class="bar" style="width: {{ $orders > 0 ? ($statusStats['cancelled'] / $orders * 100) : 0 }}%"></div>
                <span class="label">Cancelled ({{ $statusStats['cancelled'] }})</span>
            </div>
        </div>
    </div>

    <div class="card latest-orders-card">
        <h2>Latest Orders</h2>
        <table class="orders-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($latestOrders as $order)
                <tr>
                    <td>#{{ $order->id }}</td>
                    <td>{{ $order->customer_name }}</td>
                    <td>${{ number_format($order->total, 2) }}</td>
                    <td>
                        <span class="status-badge status-{{ $order->status }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>
                    <td><a href="{{ route('admin.orders.show',$order) }}" class="btn-view">View</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
const chartData = {
    weekly: {
        orders: @json($weeklyOrders),
        sales: @json($weeklySales)
    },
    monthly: {
        orders: @json($monthlyOrders),
        sales: @json($monthlySales)
    },
    yearly: {
        orders: @json($yearlyOrders),
        sales: @json($yearlySales)
    }
};

let currentPeriod = 'weekly';

function updateChart(period) {
    currentPeriod = period;
    const data = chartData[period];
    let labels = [];
    let orders = [];
    let sales = [];
    
    // Ensure all time periods are displayed
    if (period === 'weekly') {
        const allDays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        labels = allDays;
        orders = allDays.map(day => data.orders[day] || 0);
        sales = allDays.map(day => data.sales[day] || 0);
    } else if (period === 'monthly') {
        const allMonths = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        labels = allMonths;
        orders = allMonths.map(month => data.orders[month] || 0);
        sales = allMonths.map(month => data.sales[month] || 0);
    } else if (period === 'yearly') {
        const currentYear = new Date().getFullYear();
        labels = [];
        orders = [];
        sales = [];
        for (let i = 4; i >= 0; i--) {
            const year = (currentYear - i).toString();
            labels.push(year);
            orders.push(data.orders[year] || 0);
            sales.push(data.sales[year] || 0);
        }
    }
    
    const maxOrders = Math.max(...orders, 1);
    const maxSales = Math.max(...sales, 1);
    
    const ordersChart = document.getElementById('ordersChart');
    const salesChart = document.getElementById('salesChart');
    const chartLabels = document.getElementById('chartLabels');
    
    ordersChart.innerHTML = '';
    salesChart.innerHTML = '';
    chartLabels.innerHTML = '';
    
    labels.forEach((label, index) => {
        const orderValue = orders[index] || 0;
        const salesValue = sales[index] || 0;
        
        const orderHeight = (orderValue / maxOrders * 100);
        const salesHeight = (salesValue / maxSales * 100);
        
        ordersChart.innerHTML += `
            <div class="chart-bar">
                <div class="bar orders-bar" style="height: ${orderHeight}%"></div>
                <span class="bar-label">${orderValue}</span>
            </div>
        `;
        
        salesChart.innerHTML += `
            <div class="chart-bar">
                <div class="bar sales-bar" style="height: ${salesHeight}%"></div>
                <span class="bar-label">$${salesValue > 0 ? salesValue.toFixed(0) : '0'}</span>
            </div>
        `;
        
        chartLabels.innerHTML += `<span class="date-label">${label}</span>`;
    });
}

document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        updateChart(this.dataset.period);
    });
});

updateChart('weekly');
</script>
@endsection