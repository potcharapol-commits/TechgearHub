<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: Home.php");
    exit();
}

include("db.php");

if (!isset($_GET['id'])) {
    header("Location: admin_specs.php");
    exit();
}

$template_id = intval($_GET['id']);
if ($template_id <= 0) {
    header("Location: admin_specs.php");
    exit();
}

$conn->begin_transaction();
try {
    // ลบ Parts ก่อน (เพราะมี Foreign Key)
    $conn->query("DELETE FROM spec_template_parts WHERE template_id = $template_id");

    // ลบ Template หลัก
    $conn->query("DELETE FROM spec_templates WHERE id = $template_id");

    $conn->commit();
    header("Location: admin_specs.php?msg=deleted");
    exit();
} catch (Exception $e) {
    $conn->rollback();
    header("Location: admin_specs.php?msg=error");
    exit();
}
