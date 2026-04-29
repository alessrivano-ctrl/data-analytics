<?php
require_once 'connection.php';

$conn = new Connection();
$pdo = $conn->open();

function fetchValue(PDO $pdo, string $sql)
{
    $stmt = $pdo->query($sql);
    return $stmt->fetchColumn();
}

function fetchRows(PDO $pdo, string $sql): array
{
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

$customerCount = (int) fetchValue($pdo, "SELECT COUNT(*) FROM customers");
$productCount = (int) fetchValue($pdo, "SELECT COUNT(*) FROM products");
$orderCount = (int) fetchValue($pdo, "SELECT COUNT(*) FROM orders");
$supplierCount = (int) fetchValue($pdo, "SELECT COUNT(*) FROM suppliers");

$recentOrders = fetchRows($pdo, "
    SELECT
        o.id,
        o.order_date,
        c.company AS customer,
        e.first_name AS employee_first_name,
        e.last_name AS employee_last_name,
        os.status_name,
        COALESCE(SUM(od.quantity * od.unit_price * (1 - od.discount)), 0) AS total
    FROM orders o
    LEFT JOIN customers c ON c.id = o.customer_id
    LEFT JOIN employees e ON e.id = o.employee_id
    LEFT JOIN orders_status os ON os.id = o.status_id
    LEFT JOIN order_details od ON od.order_id = o.id
    GROUP BY o.id, o.order_date, c.company, e.first_name, e.last_name, os.status_name
    ORDER BY o.order_date DESC, o.id DESC
    LIMIT 10
");

$categoryProducts = fetchRows($pdo, "
    SELECT category AS label, COUNT(*) AS value
    FROM products
    WHERE category IS NOT NULL AND category <> ''
    GROUP BY category
    ORDER BY value DESC, category ASC
");

$orderStatus = fetchRows($pdo, "
    SELECT os.status_name AS label, COUNT(o.id) AS value
    FROM orders_status os
    LEFT JOIN orders o ON o.status_id = os.id
    GROUP BY os.id, os.status_name
    ORDER BY os.id
");

$topCustomers = fetchRows($pdo, "
    SELECT c.company AS label, ROUND(SUM(od.quantity * od.unit_price * (1 - od.discount)), 2) AS value
    FROM order_details od
    INNER JOIN orders o ON o.id = od.order_id
    INNER JOIN customers c ON c.id = o.customer_id
    GROUP BY c.id, c.company
    ORDER BY value DESC
    LIMIT 8
");

$employeeSales = fetchRows($pdo, "
    SELECT CONCAT(e.first_name, ' ', e.last_name) AS label,
           ROUND(SUM(od.quantity * od.unit_price * (1 - od.discount)), 2) AS value
    FROM order_details od
    INNER JOIN orders o ON o.id = od.order_id
    INNER JOIN employees e ON e.id = o.employee_id
    GROUP BY e.id, e.first_name, e.last_name
    ORDER BY value DESC
");

$monthlySales = fetchRows($pdo, "
    SELECT DATE_FORMAT(o.order_date, '%Y-%m') AS label,
           ROUND(SUM(od.quantity * od.unit_price * (1 - od.discount)), 2) AS revenue,
           COUNT(DISTINCT o.id) AS orders
    FROM orders o
    INNER JOIN order_details od ON od.order_id = o.id
    WHERE o.order_date IS NOT NULL
    GROUP BY DATE_FORMAT(o.order_date, '%Y-%m')
    ORDER BY label
");

$inventoryCategory = fetchRows($pdo, "
    SELECT p.category AS label, COALESCE(SUM(it.quantity), 0) AS value
    FROM products p
    LEFT JOIN inventory_transactions it ON it.product_id = p.id AND it.transaction_type = 1
    WHERE p.category IS NOT NULL AND p.category <> ''
    GROUP BY p.category
    ORDER BY value DESC
    LIMIT 8
");

$paymentMonths = fetchRows($pdo, "
    SELECT DATE_FORMAT(order_date, '%Y-%m') AS month,
           COALESCE(payment_type, 'Unspecified') AS payment_type,
           COUNT(*) AS value
    FROM orders
    WHERE order_date IS NOT NULL
    GROUP BY DATE_FORMAT(order_date, '%Y-%m'), COALESCE(payment_type, 'Unspecified')
    ORDER BY month, payment_type
");

$productPrices = fetchRows($pdo, "
    SELECT product_name AS label,
           CAST(standard_cost AS DECIMAL(10, 2)) AS x,
           CAST(list_price AS DECIMAL(10, 2)) AS y
    FROM products
    WHERE standard_cost IS NOT NULL AND list_price IS NOT NULL
    ORDER BY product_name
");

$productDemand = fetchRows($pdo, "
    SELECT p.product_name AS label,
           SUM(od.quantity) AS x,
           ROUND(SUM(od.quantity * od.unit_price * (1 - od.discount)), 2) AS y,
           COUNT(DISTINCT od.order_id) AS r
    FROM order_details od
    INNER JOIN products p ON p.id = od.product_id
    GROUP BY p.id, p.product_name
    ORDER BY y DESC
    LIMIT 15
");

$priceRanges = fetchRows($pdo, "
    SELECT
        CASE
            WHEN list_price < 10 THEN 'Under $10'
            WHEN list_price < 20 THEN '$10-$19'
            WHEN list_price < 30 THEN '$20-$29'
            WHEN list_price < 50 THEN '$30-$49'
            ELSE '$50+'
        END AS label,
        COUNT(*) AS value,
        CASE
            WHEN list_price < 10 THEN 1
            WHEN list_price < 20 THEN 2
            WHEN list_price < 30 THEN 3
            WHEN list_price < 50 THEN 4
            ELSE 5
        END AS sort_order
    FROM products
    GROUP BY label, sort_order
    ORDER BY sort_order
");

$chartData = [
    'categoryProducts' => [
        'labels' => array_column($categoryProducts, 'label'),
        'data' => array_map('intval', array_column($categoryProducts, 'value')),
    ],
    'orderStatus' => [
        'labels' => array_column($orderStatus, 'label'),
        'data' => array_map('intval', array_column($orderStatus, 'value')),
    ],
    'topCustomers' => [
        'labels' => array_column($topCustomers, 'label'),
        'data' => array_map('floatval', array_column($topCustomers, 'value')),
    ],
    'employeeSales' => [
        'labels' => array_column($employeeSales, 'label'),
        'data' => array_map('floatval', array_column($employeeSales, 'value')),
    ],
    'monthlySales' => [
        'labels' => array_column($monthlySales, 'label'),
        'revenue' => array_map('floatval', array_column($monthlySales, 'revenue')),
        'orders' => array_map('intval', array_column($monthlySales, 'orders')),
    ],
    'inventoryCategory' => [
        'labels' => array_column($inventoryCategory, 'label'),
        'data' => array_map('intval', array_column($inventoryCategory, 'value')),
    ],
    'paymentMethods' => buildStackedPaymentData($paymentMonths),
    'productPrices' => array_map(static function ($row) {
        return [
            'label' => $row['label'],
            'x' => (float) $row['x'],
            'y' => (float) $row['y'],
        ];
    }, $productPrices),
    'productDemand' => array_map(static function ($row) {
        return [
            'label' => $row['label'],
            'x' => (float) $row['x'],
            'y' => (float) $row['y'],
            'r' => max(4, min(18, (int) $row['r'] * 3)),
        ];
    }, $productDemand),
    'priceRanges' => [
        'labels' => array_column($priceRanges, 'label'),
        'data' => array_map('intval', array_column($priceRanges, 'value')),
    ],
];

$conn->close();

function buildStackedPaymentData(array $rows): array
{
    $months = [];
    $methods = [];
    $matrix = [];

    foreach ($rows as $row) {
        $month = $row['month'];
        $method = $row['payment_type'];
        $months[$month] = true;
        $methods[$method] = true;
        $matrix[$method][$month] = (int) $row['value'];
    }

    $monthLabels = array_keys($months);
    $methodLabels = array_keys($methods);

    return [
        'labels' => $monthLabels,
        'datasets' => array_map(static function ($method) use ($monthLabels, $matrix) {
            return [
                'label' => $method,
                'data' => array_map(static function ($month) use ($method, $matrix) {
                    return $matrix[$method][$month] ?? 0;
                }, $monthLabels),
            ];
        }, $methodLabels),
    ];
}
?>
