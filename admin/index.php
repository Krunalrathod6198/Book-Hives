<?php
$conn = mysqli_connect("localhost", "root", "", "book_hives");
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}

// Total orders
$totalOrdersQuery = "SELECT COUNT(*) as total_orders FROM purchases";
$totalOrdersResult = mysqli_query($conn, $totalOrdersQuery);
$totalOrders = mysqli_fetch_assoc($totalOrdersResult)['total_orders'];

// Total revenue
$totalRevenueQuery = "SELECT SUM(total) as total_revenue FROM purchases";
$totalRevenueResult = mysqli_query($conn, $totalRevenueQuery);
$totalRevenue = mysqli_fetch_assoc($totalRevenueResult)['total_revenue'] ?? 0;

// Order status summary
$statusQuery = "SELECT order_status, COUNT(*) as count FROM purchases GROUP BY order_status";
$statusResult = mysqli_query($conn, $statusQuery);
$statusSummary = [];
while ($row = mysqli_fetch_assoc($statusResult)) {
  $statusSummary[$row['order_status']] = $row['count'];
}

// Daily analytics
$enhancedDailyQuery = "
  SELECT 
    DATE(purchase_date) AS order_date,
    COUNT(*) AS order_count,
    SUM(total) AS total_revenue,
    SUM(CASE WHEN order_status = 'Cancelled' THEN 1 ELSE 0 END) AS cancelled_orders,
    SUM(CASE WHEN order_status = 'Delivered' THEN 1 ELSE 0 END) AS delivered_orders
  FROM purchases 
  GROUP BY DATE(purchase_date) 
  ORDER BY order_date ASC
";
$enhancedDailyResult = mysqli_query($conn, $enhancedDailyQuery);
$enhancedDailyData = [];

while ($row = mysqli_fetch_assoc($enhancedDailyResult)) {
  $date = $row['order_date'];
  $enhancedDailyData[$date] = [
    'orders' => $row['order_count'],
    'revenue' => $row['total_revenue'] ?? 0,
    'cancelled' => $row['cancelled_orders'],
    'delivered' => $row['delivered_orders']
  ];
}
?>

<?php include "adminheader.php"; ?>

<!-- Custom Styling -->
<style>
  .card {
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
  }

  .card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
  }

  .card-header {
    background: linear-gradient(to right, #1e3c72, #2a5298);
    color: #fff;
    font-weight: 600;
    font-size: 1rem;
    border-top-left-radius: 12px;
    border-top-right-radius: 12px;
  }

  .card-body canvas {
    padding: 10px;
    margin-top: 10px;
    background-color: whitesmoke;
  }

  .small-font {
    font-size: 0.85rem;
  }
</style>

<!-- Main Content -->
<div class="clearfix"></div>
<div class="content-wrapper">
  <div class="container-fluid">

    <!-- Dashboard Cards -->
    <div class="row mt-3">
      <div class="col-12 col-md-6 col-xl-3">
        <div class="card bg-primary text-white">
          <div class="card-body">
            <h5 class="mb-0"><?php echo $totalOrders; ?> <span class="float-right"><i class="fa fa-shopping-cart"></i></span></h5>
            <div class="progress my-3" style="height:3px;">
              <div class="progress-bar bg-light" style="width:100%"></div>
            </div>
            <p class="mb-0 small-font">Total Orders</p>
          </div>
        </div>
      </div>

      <div class="col-12 col-md-6 col-xl-3">
        <div class="card bg-success text-white">
          <div class="card-body">
            <h5 class="mb-0">₹ <?php echo number_format($totalRevenue); ?> <span class="float-right"><i class="fa fa-rupee-sign"></i></span></h5>
            <div class="progress my-3" style="height:3px;">
              <div class="progress-bar bg-light" style="width:100%"></div>
            </div>
            <p class="mb-0 small-font">Total Revenue</p>
          </div>
        </div>
      </div>

      <?php foreach ($statusSummary as $status => $count): ?>
        <div class="col-12 col-md-6 col-xl-3">
          <div class="card bg-info text-white">
            <div class="card-body">
              <h5 class="mb-0"><?php echo $count; ?> <span class="float-right"><i class="fa fa-list"></i></span></h5>
              <div class="progress my-3" style="height:3px;">
                <div class="progress-bar bg-light" style="width:100%"></div>
              </div>
              <p class="mb-0 small-font"><?php echo htmlspecialchars($status); ?> Orders</p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <!-- Bar Chart - Order Status -->
    <div class="row mt-4">
      <div class="col-12">
        <div class="card">
          <div class="card-header">Order Status Analytics</div>
          <div class="card-body" style="height: 400px;">
            <canvas id="orderStatusChart"></canvas>
          </div>
        </div>
      </div>
    </div>

    <!-- Line Chart - Daily Trends -->
    <div class="row mt-4">
      <div class="col-12">
        <div class="card">
          <div class="card-header">Comprehensive Order Trends</div>
          <div class="card-body">
            <canvas id="orderLineChart" style="height: 400px;"></canvas>
          </div>
        </div>
      </div>
    </div>

    <div class="overlay toggle-menu"></div>
  </div>
</div>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- Chart Scripts -->
<script>
  // Bar Chart - Order Status
  const statusData = <?php echo json_encode($statusSummary); ?>;
  const statusLabels = Object.keys(statusData);
  const statusCounts = Object.values(statusData);

  const backgroundColors = statusLabels.map(status => {
    const statusLower = status.toLowerCase();
    if (statusLower === 'cancelled') return '#dc3545';
    if (statusLower === 'shipped') return '#007bff';
    if (statusLower === 'delivered') return '#28a745';
    if (statusLower === 'pending') return '#f39c12';
    if (statusLower === 'returned') return '#6c757d';
    return '#17a2b8';
  });

  const ctxBar = document.getElementById('orderStatusChart').getContext('2d');
  new Chart(ctxBar, {
    type: 'bar',
    data: {
      labels: statusLabels,
      datasets: [{
        label: 'Order Count',
        data: statusCounts,
        backgroundColor: backgroundColors,
        borderRadius: 6,
        borderSkipped: false,
        barThickness: 40
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { display: false },
        title: {
          display: true,
          text: 'Order Status Distribution',
          font: { size: 20 },
          padding: { top: 10, bottom: 20 }
        }
      },
      scales: {
        x: {
          grid: { display: false },
          ticks: { font: { size: 14 } }
        },
        y: {
          beginAtZero: true,
          ticks: {
            stepSize: 1,
            font: { size: 14 }
          },
          title: {
            display: true,
            text: 'Number of Orders',
            font: { size: 14 }
          }
        }
      }
    }
  });

  // Line Chart - Daily Trends
  const detailedDailyData = <?php echo json_encode($enhancedDailyData); ?>;
  const dates = Object.keys(detailedDailyData);
  const orders = dates.map(date => detailedDailyData[date].orders);
  const revenue = dates.map(date => detailedDailyData[date].revenue);
  const cancelled = dates.map(date => detailedDailyData[date].cancelled);
  const delivered = dates.map(date => detailedDailyData[date].delivered);

  const ctxLine = document.getElementById('orderLineChart').getContext('2d');
  new Chart(ctxLine, {
    type: 'line',
    data: {
      labels: dates,
      datasets: [
        {
          label: 'Orders',
          data: orders,
          borderColor: '#007bff',
          backgroundColor: '#007bff33',
          fill: true,
          tension: 0.3
        },
        {
          label: 'Revenue (₹)',
          data: revenue,
          borderColor: '#28a745',
          backgroundColor: '#28a74533',
          fill: true,
          tension: 0.3
        },
        {
          label: 'Cancelled',
          data: cancelled,
          borderColor: '#dc3545',
          backgroundColor: '#dc354533',
          fill: true,
          tension: 0.3
        },
        {
          label: 'Delivered',
          data: delivered,
          borderColor: '#17a2b8',
          backgroundColor: '#17a2b833',
          fill: true,
          tension: 0.3
        }
      ]
    },
    options: {
      responsive: true,
      plugins: {
        legend: { display: true },
        title: {
          display: true,
          text: 'Daily Order Trends',
          font: { size: 20 }
        }
      },
      scales: {
        y: {
          beginAtZero: true,
          ticks: { stepSize: 1 }
        }
      }
    }
  });
</script>

<a href="javascript:void(0);" class="back-to-top"><i class="fa fa-angle-double-up"></i></a>

<?php include "adfooter.php"; ?>
