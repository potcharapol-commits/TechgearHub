<?php
include("admin_header.php");
include("db.php");

// (โค้ดเดิม) ...
$component_list = [
    'cpu' => ['name_th' => 'ซีพียู (CPU)', 'cat_id' => 2],
    'mainboard' => ['name_th' => 'เมนบอร์ด', 'cat_id' => 4],
    'ram' => ['name_th' => 'แรม (RAM)', 'cat_id' => 5],
    'gpu' => ['name_th' => 'การ์ดจอ (GPU)', 'cat_id' => 3],
    'storage' => ['name_th' => 'อุปกรณ์จัดเก็บข้อมูล', 'cat_id' => 6],
    'psu' => ['name_th' => 'พาวเวอร์ซัพพลาย (PSU)', 'cat_id' => 7],
    'case' => ['name_th' => 'เคส (Case)', 'cat_id' => 8],
    'cooler' => ['name_th' => 'ชุดระบายความร้อน', 'cat_id' => 9],
    'monitor' => ['name_th' => 'จอมอนิเตอร์', 'cat_id' => 10],
];
$use_cases = ['work', 'gaming', 'creative'];

$template_id = null;
$template = ['template_name' => '', 'use_case' => '', 'budget' => '', 'is_active' => 1];
$parts = [];
$selected_products_info = []; // ✅ (แก้ไข) แก้ปัญหา N+1 Query
$total_price_init = 0; // ✅ (ใหม่) สำหรับคำนวณราคารวมเริ่มต้น

// --- ตรวจสอบว่าเป็นการแก้ไขหรือสร้างใหม่ ---
if (isset($_GET['id'])) {
    // โหมดแก้ไข
    $template_id = intval($_GET['id']);
    $template = $conn->query("SELECT * FROM spec_templates WHERE id = $template_id")->fetch_assoc();

    $partsResult = $conn->query("SELECT component_key, product_id FROM spec_template_parts WHERE template_id = $template_id");
    while ($row = $partsResult->fetch_assoc()) {
        $parts[$row['component_key']] = $row['product_id'];
    }

    // ✅ (แก้ไข) ดึงข้อมูลสินค้าทั้งหมดในครั้งเดียว (แก้ N+1 Query)
    if (!empty($parts)) {
        $product_ids = implode(",", array_values($parts));
        $info_sql = "SELECT product_id, product_name, price FROM products WHERE product_id IN ($product_ids)";
        $info_result = $conn->query($info_sql);
        while ($p_data = $info_result->fetch_assoc()) {
            $selected_products_info[$p_data['product_id']] = $p_data;
            // (เราจะคำนวณราคารวมใน JavaScript แทน)
        }
    }
}

// --- ตรรกะการบันทึกข้อมูล ---
if (isset($_POST['submit'])) {
    $template_id = intval($_POST['template_id']);
    $template_name = $conn->real_escape_string($_POST['template_name']);
    $use_case = $conn->real_escape_string($_POST['use_case']);
    $budget = intval($_POST['budget']);
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    $posted_parts = $_POST['parts'] ?? [];

    // ✅ (ใหม่) เพิ่มการตรวจสอบ Validation
    $errors = [];
    $required_keys = ['cpu', 'mainboard', 'ram', 'storage', 'psu', 'case'];
    foreach ($required_keys as $key) {
        if (empty($posted_parts[$key]) || intval($posted_parts[$key]) <= 0) {
            $errors[] = "กรุณาเลือก " . $component_list[$key]['name_th'];
        }
    }

    if (!empty($errors)) {
        // (ส่วนแสดง Error, สามารถปรับแต่งให้สวยงามได้)
        echo "<div class='alert alert-danger'><h3>เกิดข้อผิดพลาด:</h3><ul>";
        foreach ($errors as $err) {
            echo "<li>$err</li>";
        }
        echo "</ul><a href='javascript:history.back()' class='btn btn-secondary'>ย้อนกลับ</a></div>";
        exit;
    }

    $conn->begin_transaction();
    try {
        // 1. อัปเดตหรือเพิ่ม Template หลัก
        if ($template_id > 0) {
            $stmt = $conn->prepare("UPDATE spec_templates SET template_name = ?, use_case = ?, budget = ?, is_active = ? WHERE id = ?");
            $stmt->bind_param("ssiii", $template_name, $use_case, $budget, $is_active, $template_id);
        } else {
            $stmt = $conn->prepare("INSERT INTO spec_templates (template_name, use_case, budget, is_active) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssii", $template_name, $use_case, $budget, $is_active);
        }
        $stmt->execute();
        if ($template_id == 0) {
            $template_id = $conn->insert_id;
        }
        $stmt->close();

        // 2. ลบ Parts เก่าทั้งหมด
        $conn->query("DELETE FROM spec_template_parts WHERE template_id = $template_id");

        // 3. เพิ่ม Parts ใหม่
        $parts_stmt = $conn->prepare("INSERT INTO spec_template_parts (template_id, component_key, product_id) VALUES (?, ?, ?)");
        foreach ($posted_parts as $key => $product_id) {
            $product_id = intval($product_id);
            if ($product_id > 0) {
                $parts_stmt->bind_param("isi", $template_id, $key, $product_id);
                $parts_stmt->execute();
            }
        }
        $parts_stmt->close();

        $conn->commit();
        header("Location: admin_specs.php?msg=saved");
        exit();
    } catch (Exception $e) {
        $conn->rollback();
        echo "Error: " . $e->getMessage();
    }
}

?>
<title><?= $template_id ? 'แก้ไขสเปค' : 'สร้างสเปคใหม่' ?></title>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
<style>
    /* ... (โค้ด CSS ของ Select2 เดิม) ... */
    .select2-container .select2-selection--single {
        height: calc(2.4rem + 2px);
        padding: .375rem .75rem;
    }

    .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
        line-height: 1.6;
    }

    .select2-container--bootstrap-5 .select2-selection--single .select2-selection__arrow {
        top: 0.4rem;
    }

    .select2-search__field {
        font-family: 'Prompt', sans-serif !important;
    }

    /* (ใหม่) สไตล์สำหรับ Price Control */
    .price-summary {
        position: sticky;
        top: 80px;
        background: #fff;
        padding: 20px;
        border-radius: 8px;
        border: 1px solid #ddd;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
    }

    .price-summary h4 {
        margin-top: 0;
    }

    #running_total {
        font-size: 2em;
        font-weight: 700;
        color: #0d6efd;
    }

    #budget_status.over-budget {
        color: #dc3545;
        font-weight: 600;
    }

    #budget_status.under-budget {
        color: #198754;
        font-weight: 600;
    }
</style>

<main class="container">
    <div class="content-wrapper">
        <h2 class="mb-4"><?= $template_id ? 'แก้ไขสเปค #' . $template_id : 'สร้างสเปคใหม่' ?></h2>

        <form method="post">
            <input type="hidden" name="template_id" value="<?= $template_id ?>">

            <div class="row">
                <div class="col-md-8">
                    <h4>1. ข้อมูลหลัก</h4>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">ชื่อสเปค</label>
                            <input type="text" name="template_name" value="<?= htmlspecialchars($template['template_name']) ?>" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">การใช้งาน</label>
                            <select name="use_case" class="form-select" required>
                                <option value="">-- เลือก --</option>
                                <?php foreach ($use_cases as $uc): ?>
                                    <option value="<?= $uc ?>" <?= ($template['use_case'] == $uc) ? 'selected' : '' ?>><?= ucfirst($uc) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">งบประมาณ (ตัวเลขเท่านั้น)</label>
                            <input type="number" name="budget" id="budget_input" value="<?= htmlspecialchars($template['budget']) ?>" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3 d-flex align-items-end">
                            <div class="form-check form-switch mb-3">
                                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" <?= ($template['is_active'] ? 'checked' : '') ?>>
                                <label class="form-check-label" for="is_active">เปิดใช้งาน</label>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <h4>2. เลือกส่วนประกอบ</h4>
                    <div class="row">
                        <?php foreach ($component_list as $key => $info): ?>
                            <div class="col-md-6 mb-3">
                                <label class="form-label"><?= $info['name_th'] ?></label>
                                <select name="parts[<?= $key ?>]"
                                    id="select_<?= $key ?>"
                                    class="form-select product-search"
                                    data-category-id="<?= $info['cat_id'] ?>"
                                    data-component-key="<?= $key ?>">
                                    <?php
                                    // (แก้ไข) ใช้ Logic ใหม่ที่แก้ N+1 Query
                                    if (isset($parts[$key]) && isset($selected_products_info[$parts[$key]])) {
                                        $pid = $parts[$key];
                                        $p_data = $selected_products_info[$pid];
                                        $p_text = $p_data['product_name'] . " (" . number_format($p_data['price'], 0) . " บ.)";
                                        echo "<option value='{$pid}' selected>{$p_text}</option>";
                                    } else {
                                        $is_optional = in_array($key, ['gpu', 'cooler', 'monitor']);
                                        echo "<option value=''>-- " . ($is_optional ? '(ไม่บังคับ)' : 'เลือกสินค้า') . " --</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="price-summary">
                        <h4>สรุปราคารวม</h4>
                        <h2 id="running_total">0 บาท</h2>
                        <hr>
                        <p><strong>งบประมาณที่ตั้งไว้:</strong> <span id="budget_display">0 บาท</span></p>
                        <p><strong>ส่วนต่าง:</strong> <span id="budget_status">-</span></p>
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" name="submit" class="btn btn-primary">บันทึกสเปค</button>
                <a href="admin_specs.php" class="btn btn-secondary">ยกเลิก</a>
            </div>
        </form>
    </div>
</main>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    // (ส่วน State และ ฟังก์ชัน updateTotalPrice() ยังคงเดิม)
    let selectedParts = {};
    let selectedPrices = {};
    let budget = 0;

    function updateTotalPrice() {
        let total = 0;
        for (const key in selectedPrices) {
            total += parseFloat(selectedPrices[key]) || 0;
        }
        budget = parseInt($('#budget_input').val()) || 0;
        let diff = budget - total;
        $('#running_total').text(total.toLocaleString('th-TH') + " บาท");
        $('#budget_display').text(budget.toLocaleString('th-TH') + " บาท");
        if (total > 0) {
            if (diff >= 0) {
                $('#budget_status').text(diff.toLocaleString('th-TH') + " บาท (อยู่ในงบ)").removeClass('over-budget').addClass('under-budget');
            } else {
                $('#budget_status').text(Math.abs(diff).toLocaleString('th-TH') + " บาท (เกินงบ)").removeClass('under-budget').addClass('over-budget');
            }
        } else {
            $('#budget_status').text('-').removeClass('over-budget under-budget');
        }
    }

    $(document).ready(function() {
        // (ส่วนตั้งค่าราคารวมเริ่มต้น ยังคงเดิม)
        let initialPrices = {};
        <?php foreach ($parts as $key => $pid): ?>
            <?php if (isset($selected_products_info[$pid])): ?>
                initialPrices['<?= $key ?>'] = <?= floatval($selected_products_info[$pid]['price']) ?>;
            <?php endif; ?>
        <?php endforeach; ?>
        selectedPrices = initialPrices;
        updateTotalPrice();

        $('#budget_input').on('input', updateTotalPrice);

        // (ส่วนตั้งค่า Select2 ยังคงเดิม)
        $('.product-search').each(function() {
            const selectElement = $(this);
            const componentKey = selectElement.data('component-key');

            selectElement.select2({
                theme: "bootstrap-5",
                placeholder: '-- ค้นหาสินค้า --',
                allowClear: true,
                ajax: {
                    url: 'admin_search_products.php',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        let query = {
                            term: params.term,
                            cat_id: selectElement.data('category-id')
                        };
                        // (Logic ความเข้ากันได้ ยังคงเดิม)
                        if (componentKey === 'mainboard') {
                            if (selectedParts.cpu) {
                                query.socket = selectedParts.cpu.socket_type;
                            }
                        }
                        if (componentKey === 'ram') {
                            if (selectedParts.mainboard) {
                                query.ram_type = selectedParts.mainboard.memory_type;
                            }
                        }
                        return query;
                    },
                    processResults: function(data) {
                        return {
                            results: data.results
                        };
                    },
                    cache: true
                }
            });
        });

        // --- จัดการ Event เมื่อ "เลือก" สินค้า (Price + Compatibility) ---
        $('.product-search').on('select2:select', function(e) {
            const data = e.params.data;
            const key = $(this).data('component-key');

            selectedPrices[key] = parseFloat(data.price) || 0;
            selectedParts[key] = data;
            // updateTotalPrice(); // ⚠️ (ย้ายไปเรียกตอนท้าย)

            // 2. จัดการความเข้ากันได้
            if (key === 'cpu') {
                // ✅ (แก้ไข) ต้อง trigger 'select2:clear' เพื่อล้างราคาด้วย
                $('#select_mainboard').val(null).trigger('change').trigger('select2:clear');
                $('#select_ram').val(null).trigger('change').trigger('select2:clear');
            }
            if (key === 'mainboard') {
                // ✅ (แก้ไข) ต้อง trigger 'select2:clear' เพื่อล้างราคาด้วย
                $('#select_ram').val(null).trigger('change').trigger('select2:clear');
            }

            updateTotalPrice(); // ✅ เรียก updateTotalPrice() แค่ครั้งเดียวตอนท้าย
        });

        // --- จัดการ Event เมื่อ "ล้าง" สินค้า ---
        $('.product-search').on('select2:clear', function(e) {
            const key = $(this).data('component-key');

            // 1. อัปเดตราคา
            selectedPrices[key] = 0;
            delete selectedParts[key];
            // updateTotalPrice(); // ⚠️ (ย้ายไปเรียกตอนท้าย)

            // 2. จัดการความเข้ากันได้ (Recursive Clear)
            if (key === 'cpu') {
                // ✅ (แก้ไข) ต้อง trigger 'select2:clear' เพื่อล้างราคาด้วย
                $('#select_mainboard').val(null).trigger('change').trigger('select2:clear');
                $('#select_ram').val(null).trigger('change').trigger('select2:clear');
            }
            if (key === 'mainboard') {
                // ✅ (แก้ไข) ต้อง trigger 'select2:clear' เพื่อล้างราคาด้วย
                $('#select_ram').val(null).trigger('change').trigger('select2:clear');
            }

            updateTotalPrice(); // ✅ เรียก updateTotalPrice() แค่ครั้งเดียวตอนท้าย
        });
    });
</script>

</main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>