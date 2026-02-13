<?php
include("admin_header.php");
include("db.php");
?>
<title>Admin - จัดการสเปค</title>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

<main class="container-fluid px-4">
    <div class="content-wrapper">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0">จัดการสเปคอัตโนมัติ (Wizard)</h2>
            <a href="admin_spec_form.php" class="btn btn-success">+ สร้างสเปคใหม่</a>
        </div>

        <table id="specTable" class="table table-striped table-bordered" style="width:100%">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>ชื่อสเปค</th>
                    <th>การใช้งาน</th>
                    <th>งบประมาณ (บาท)</th>
                    <th>สถานะ</th>
                    <th>การจัดการ</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM spec_templates ORDER BY budget ASC";
                $result = $conn->query($sql);
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                        <td>{$row['id']}</td>
                        <td>" . htmlspecialchars($row['template_name']) . "</td>
                        <td>" . htmlspecialchars($row['use_case']) . "</td>
                        <td>" . number_format($row['budget']) . "</td>
                        <td>" . ($row['is_active'] ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>') . "</td>
                        <td>
                            <a href='admin_spec_form.php?id={$row['id']}' class='btn btn-warning btn-sm'>แก้ไข</a>
                            <a href='admin_spec_delete.php?id={$row['id']}' class='btn btn-danger btn-sm' onclick=\"return confirm('คุณต้องการลบสเปคนี้ใช่หรือไม่?')\">ลบ</a>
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
        $('#specTable').DataTable({
            "order": [
                [3, "asc"]
            ] // เรียงตามงบ
        });
    });
</script>

</main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>