<?php
include 'db.php';

header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

$category_id = $data['category_id'] ?? null;
$search = $data['search'] ?? '';
$sort = $data['sort'] ?? 'name_asc'; // Set default sort
$filters = $data['filters'] ?? [];

$details_tables = [
    1 => ['table' => 'notebook_details', 'alias' => 'nd'],
    2 => ['table' => 'cpu_details', 'alias' => 'cd'],
    3 => ['table' => 'vga_details', 'alias' => 'vd'],
    5 => ['table' => 'ram_details', 'alias' => 'rd'],
    10 => ['table' => 'monitor_details', 'alias' => 'md'],
];

// Use Subquery to get a single image per product to prevent duplicates
$sql = "SELECT p.*, c.category_name, img.image_url";
$from_and_joins = "
    FROM products p
    JOIN categories c ON p.category_id = c.category_id
    LEFT JOIN (
        SELECT product_id, MIN(image_url) as image_url
        FROM product_images
        GROUP BY product_id
    ) AS img ON p.product_id = img.product_id
";

$where_clauses = [];
$params = [];
$param_types = "";

if ($category_id && isset($details_tables[$category_id])) {
    $table_info = $details_tables[$category_id];
    $from_and_joins .= " LEFT JOIN {$table_info['table']} AS {$table_info['alias']} ON p.product_id = {$table_info['alias']}.product_id";
}

if ($category_id) {
    $where_clauses[] = "p.category_id = ?";
    $params[] = $category_id;
    $param_types .= "i";
}

if ($search) {
    $where_clauses[] = "p.product_name LIKE ?";
    $params[] = "%$search%";
    $param_types .= "s";
}

if (!empty($filters) && $category_id && isset($details_tables[$category_id])) {
    $table_alias = $details_tables[$category_id]['alias'];
    foreach ($filters as $column => $values) {
        if (!empty($values)) {
            $placeholders = implode(',', array_fill(0, count($values), '?'));
            $where_clauses[] = "{$table_alias}.{$column} IN ($placeholders)";
            foreach ($values as $value) {
                $params[] = $value;
                $param_types .= "s";
            }
        }
    }
}

$sql .= $from_and_joins;
if (!empty($where_clauses)) {
    $sql .= " WHERE " . implode(" AND ", $where_clauses);
}

// Sorting logic
$order_by = " ORDER BY ";
switch ($sort) {
    case 'price_asc':
        $order_by .= "p.price ASC";
        break;
    case 'price_desc':
        $order_by .= "p.price DESC";
        break;
    case 'name_asc':
    default:
        $order_by .= "p.product_name ASC";
        break;
}
$sql .= $order_by;

$stmt = $conn->prepare($sql);
if ($stmt === false) {
    echo json_encode(['error' => 'Query preparation failed: ' . $conn->error]);
    exit();
}

if ($param_types) {
    $stmt->bind_param($param_types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

$products = [];
while ($row = $result->fetch_assoc()) {
    $products[] = $row;
}

echo json_encode($products);
$stmt->close();
$conn->close();
