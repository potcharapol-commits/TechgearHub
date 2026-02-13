<?php
include("admin_header.php"); // (ใหม่) Header จัดการ Security
include("db.php");
?>
<title>Admin - จัดการออเดอร์</title>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

<main class="container-fluid px-4">
    <div class="content-wrapper">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0">จัดการออเดอร์</h2>
        </div>

        <table id="orderTable" class="table table-striped table-bordered" style="width:100%">
            <thead class="table-dark">
                <tr>
                    <th>ID ออเดอร์</th>
                    <th>ลูกค้า</th>
                    <th>วันที่สั่งซื้อ</th>
                    <th>ราคารวม</th>
                    <th>สถานะ</th>
                    <th>การจัดการ</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // ดึงข้อมูลออเดอร์ join กับ user
                $sql = "SELECT o.*, u.firstname, u.lastname 
                        FROM orders o
                        JOIN users u ON o.user_id = u.id
                        ORDER BY o.created_at DESC";
                $result = $conn->query($sql);
                while ($row = $result->fetch_assoc()) {

                    $status = htmlspecialchars($row['status']);
                    $status_badge = '';
                    switch ($status) {
                        case 'pending':
                            $status_badge = 'bg-warning text-dark';
                            break;
                        case 'processing':
                            $status_badge = 'bg-info text-dark';
                            break;
                        case 'shipped':
                            $status_badge = 'bg-primary';
                            break;
                        case 'completed':
                            $status_badge = 'bg-success';
                            break;
                        case 'cancelled':
                            $status_badge = 'bg-danger';
                            break;
                        default:
                            $status_badge = 'bg-secondary';
                    }

                    echo "<tr>
                        <td>{$row['id']}</td>
                        <td>" . htmlspecialchars($row['firstname'] . ' ' . $row['lastname']) . "</td>
                        <td>{$row['created_at']}</td>
                        <td>" . number_format($row['total_price'], 2) . "</td>
                        <td>
                            <span class='badge {$status_badge}'>{$status}</span>
                        </td>
                        <td>
                            <a href='admin_order_details.php?id={$row['id']}' class='btn btn-primary btn-sm'><i class='bi bi-eye-fill'></i> ดูรายละเอียด</a>
                        </td>
                    </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</main>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(document).ready(function() {
        $('#orderTable').DataTable({
            "order": [
                [0, "desc"]
            ]
        });
    });
</script>

</main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>