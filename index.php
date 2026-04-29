<?php require_once 'read.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Northwind Analytics Dashboard</title>

  <link rel="stylesheet" href="assets/css/all.min.css">
  <link rel="stylesheet" href="assets/css/ionicons.min.css">
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/css/adminlte.min.css">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
  <div class="content-wrapper ml-0">
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-8">
            <h1 class="m-0">Northwind Analytics Dashboard</h1>
          </div>
        </div>
      </div>
    </div>

    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box">
              <span class="info-box-icon bg-info elevation-1"><i class="fas fa-users"></i></span>
              <div class="info-box-content">
                <span class="info-box-text">Customers</span>
                <span class="info-box-number"><?= number_format($customerCount) ?></span>
              </div>
            </div>
          </div>
          <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box">
              <span class="info-box-icon bg-success elevation-1"><i class="fas fa-box"></i></span>
              <div class="info-box-content">
                <span class="info-box-text">Products</span>
                <span class="info-box-number"><?= number_format($productCount) ?></span>
              </div>
            </div>
          </div>
          <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box">
              <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-shopping-cart"></i></span>
              <div class="info-box-content">
                <span class="info-box-text">Orders</span>
                <span class="info-box-number"><?= number_format($orderCount) ?></span>
              </div>
            </div>
          </div>
          <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box">
              <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-truck"></i></span>
              <div class="info-box-content">
                <span class="info-box-text">Suppliers</span>
                <span class="info-box-number"><?= number_format($supplierCount) ?></span>
              </div>
            </div>
          </div>
        </div>

        <div class="row">
          <?php
          $charts = [
              ['categoryPieChart', 'Pie Chart', 'Products by Category'],
              ['statusDonutChart', 'Donut Chart', 'Orders by Status'],
              ['customerBarChart', 'Bar Chart', 'Top Customers by Revenue'],
              ['employeeColumnChart', 'Column Chart', 'Sales by Employee'],
              ['monthlyLineChart', 'Line Chart', 'Monthly Revenue'],
              ['monthlyMultiLineChart', 'Multi-line Chart', 'Revenue and Order Count'],
              ['inventoryAreaChart', 'Area Chart', 'Purchased Inventory by Category'],
              ['paymentStackedChart', 'Stacked Column Chart', 'Orders by Payment Type'],
              ['priceScatterChart', 'Scatter Plot', 'Product Cost vs List Price'],
              ['demandBubbleChart', 'Bubble Chart', 'Product Demand vs Revenue'],
          ];
          foreach ($charts as $chart):
          ?>
            <div class="col-12 col-lg-6">
              <div class="card chart-card">
                <div class="card-header">
                  <span class="chart-type"><?= htmlspecialchars($chart[1]) ?></span>
                  <h3 class="card-title"><?= htmlspecialchars($chart[2]) ?></h3>
                </div>
                <div class="card-body">
                  <div class="chart-container">
                    <canvas id="<?= htmlspecialchars($chart[0]) ?>"></canvas>
                  </div>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Recent Orders</h3>
              </div>
              <div class="card-body table-responsive">
                <table class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th>Order ID</th>
                      <th>Date</th>
                      <th>Customer</th>
                      <th>Employee</th>
                      <th>Status</th>
                      <th>Total</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($recentOrders as $order): ?>
                      <tr>
                        <td><?= (int) $order['id'] ?></td>
                        <td><?= htmlspecialchars(date('M d, Y', strtotime($order['order_date']))) ?></td>
                        <td><?= htmlspecialchars($order['customer'] ?? 'Unknown') ?></td>
                        <td><?= htmlspecialchars(trim(($order['employee_first_name'] ?? '') . ' ' . ($order['employee_last_name'] ?? ''))) ?></td>
                        <td><?= htmlspecialchars($order['status_name'] ?? 'Unknown') ?></td>
                        <td>$<?= number_format((float) $order['total'], 2) ?></td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>

  <footer class="main-footer ml-0">
    <strong>Northwind Analytics Dashboard</strong>
  </footer>
</div>

<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/adminlte.min.js"></script>
<script src="assets/js/chart.min.js"></script>
<script>
  const chartData = <?= json_encode($chartData, JSON_NUMERIC_CHECK) ?>;
</script>
<script src="charts.js"></script>
</body>
</html>
