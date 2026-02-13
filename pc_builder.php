<?php
session_start();
include "db.php";

// (ใหม่) ตรวจสอบสถานะล็อกอินสำหรับ JavaScript
$is_logged_in = isset($_SESSION['user']['id']);

// --- (แก้ไข) ดึงข้อมูล Modal (ลบ LIMIT 5) ---
$modal_cart_items = [];
$modal_total_price = 0;
if ($is_logged_in) {
    $user_id = $_SESSION['user']['id'];
    $modal_sql = "SELECT ci.id as cart_item_id, p.product_name, ci.quantity, ci.price, (ci.quantity * ci.price) AS subtotal,
                  (SELECT image_url FROM product_images pi WHERE pi.product_id = p.product_id LIMIT 1) AS image_url
                  FROM carts c JOIN cart_items ci ON c.id = ci.cart_id JOIN products p ON ci.product_id = p.product_id
                  WHERE c.user_id = ? AND c.status = 'active' ORDER BY ci.created_at DESC";
    $modal_stmt = $conn->prepare($modal_sql);
    $modal_stmt->bind_param("i", $user_id);
    $modal_stmt->execute();
    $modal_result = $modal_stmt->get_result();
    while ($row = $modal_result->fetch_assoc()) {
        $modal_cart_items[] = $row;
        $modal_total_price += $row['subtotal'];
    }
    $modal_stmt->close();
}

// --- รายการ Component List ---
$component_list = [
    'cpu' => ['name_th' => 'ซีพียู (CPU)', 'cat_id' => 2, 'icon' => 'fa-microchip'],
    'mainboard' => ['name_th' => 'เมนบอร์ด', 'cat_id' => 4, 'icon' => 'fa-clipboard-list'],
    'ram' => ['name_th' => 'แรม (RAM)', 'cat_id' => 5, 'icon' => 'fa-memory'],
    'cooler' => ['name_th' => 'ชุดระบายความร้อน', 'cat_id' => 9, 'icon' => 'fa-fan'],
    'gpu' => ['name_th' => 'การ์ดจอ (GPU)', 'cat_id' => 3, 'icon' => 'fa-gamepad'],
    'storage' => ['name_th' => 'อุปกรณ์จัดเก็บข้อมูล', 'cat_id' => 6, 'icon' => 'fa-hdd'],
    'psu' => ['name_th' => 'พาวเวอร์ซัพพลาย (PSU)', 'cat_id' => 7, 'icon' => 'fa-plug'],
    'case' => ['name_th' => 'เคส (Case)', 'cat_id' => 8, 'icon' => 'fa-cube'],
    'monitor' => ['name_th' => 'จอมอนิเตอร์', 'cat_id' => 10, 'icon' => 'fa-display'],
];


// 1. ตั้งค่าตัวแปรสำหรับ Header
$page_title = "TechGear Hub";
// (หน้านี้ไม่ต้องใช้ $page_css)
// (หน้านี้ไม่ต้องใช้ $login_redirect_url)
$page_title = "TechGear Hub";
$page_css = "page-specific/pc-builder.css";
// 2. เรียกใช้ Header
// (ไฟล์นี้จะแสดง <head>, <header>, และ loginModal ให้อัตโนมัติ)
include 'header.php';
?>

<main class="container-builder">

    <section class="builder-wizard">
        <div class="wizard-group">
            <label for="use-case-select">1. เลือกการใช้งาน:</label>
            <select id="use-case-select" class="form-select">
                <option value="">-- เลือกการใช้งาน --</option>
                <option value="work">🖥️ ทำงานทั่วไป / เรียน / ออฟฟิศ</option>
                <option value="gaming">🎮 เล่นเกม / สตรีมมิ่ง</option>
                <option value="creative">🎨 งานกราฟิก / ตัดต่อ / 3D</option>
            </select>
        </div>
        <div class="wizard-group">
            <label for="budget-input">2. ใส่งบประมาณของคุณ:</label>
            <input type="number" id="budget-input" class="form-control" placeholder="เช่น 30000" min="10000" step="1000">
        </div>
        <button id="suggest-spec-btn" class="btn-suggest-spec" onclick="applyBestTemplate()">
            <i class="fas fa-magic"></i> จัดสเปคให้
        </button>
    </section>

    <div class="builder-layout">
        <aside class="build-summary" id="build-summary-sidebar">
            <div class="build-summary-header">
                <h3><i class="fas fa-clipboard-list"></i> สเปคของคุณ</h3>
            </div>
            <ul class="summary-component-list">
                <?php foreach ($component_list as $key => $info): ?>
                    <li class="summary-component-row" id="row-<?= $key ?>" data-key="<?= $key ?>" data-cat-id="<?= $info['cat_id'] ?>">
                        <div class="summary-row-header">
                            <i class="fas <?= $info['icon'] ?>"></i>
                            <h4><?= $info['name_th'] ?></h4>
                            <span class="placeholder" id="placeholder-<?= $key ?>">
                                <?php
                                $is_optional = in_array($key, ['gpu', 'cooler', 'monitor']);
                                echo $is_optional ? '(ไม่บังคับ)' : 'ยังไม่เลือก';
                                ?>
                            </span>
                        </div>
                        <div class="selected-item-details" id="selected-<?= $key ?>">
                            <img src="" alt="">
                            <div class="info">
                                <p class="name"></p>
                                <p class="price"></p>
                            </div>
                            <button class="remove-btn" title="ลบ" onclick="event.stopPropagation(); removeComponent('<?= $key ?>')">&times;</button>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
            <div class="build-summary-footer">
                <div class="summary-total-price">
                    <span>ราคารวม:</span>
                    <span id="total-price">0 บาท</span>
                </div>
                <button id="add-build-to-cart-btn" class="btn-add-build-to-cart" onclick="addBuildToCart()" disabled>
                    <i class="fas fa-cart-plus"></i> เพิ่มลงตะกร้า
                </button>
                <div id="add-to-cart-error"></div>
            </div>
        </aside>

        <section class="component-selection-grid" id="component-grid-content">
            <div class="component-grid-toolbar">
                <h3 id="component-grid-title">กรุณาเลือกสเปคอัตโนมัติ หรือเลือก CPU</h3>
                <div id="component-search-bar" style="display: none;">
                    <input type="text" id="component-search" class="form-control" placeholder="ค้นหาในหมวดหมู่นี้...">
                </div>
            </div>
            <div id="component-grid-display">
                <div id="grid-message">
                    <i class="fas fa-hand-pointer fa-3x" style="color: #ccc; margin-bottom: 15px;"></i><br>
                    เริ่มต้นโดยการเลือก "จัดสเปคให้" <br>
                    หรือคลิกเลือกส่วนประกอบจากแถบด้านซ้าย
                </div>
            </div>
        </section>
    </div>
</main>

<script>
    // --- (ใหม่) ส่งสถานะ Login จาก PHP มาให้ JS ---
    const IS_USER_LOGGED_IN = <?= $is_logged_in ? 'true' : 'false' ?>;

    // --- Modal Control ---
    function openModal(modalId) {
        document.getElementById(modalId).style.display = "block";
    }

    function closeModal(modalId) {
        document.getElementById(modalId).style.display = "none";
    }

    // --- Login/Cart Modal Handlers ---
    const userIcon = document.getElementById("userIcon");
    const loginModal = document.getElementById("loginModal");
    const cartIcon = document.getElementById("cartIcon");
    const cartModal = document.getElementById("cartModal");

    if (userIcon) userIcon.addEventListener("click", (e) => {
        e.stopPropagation();
        openModal('loginModal');
        closeModal('cartModal');
    });
    if (cartIcon) cartIcon.addEventListener("click", (e) => {
        e.stopPropagation();
        if (cartModal.style.display === 'block') closeModal('cartModal');
        else {
            openModal('cartModal');
            closeModal('loginModal');
        }
    });

    window.onclick = function(event) {
        const loginM = document.getElementById('loginModal');
        if (event.target == loginM) {
            closeModal('loginModal');
        }
        if (event.target != cartModal && !cartModal.contains(event.target) && !cartIcon.contains(event.target)) {
            closeModal('cartModal');
        }
    }

    // --- PC Builder Logic ---
    let currentBuild = {};
    let currentActiveComponentKey = null;
    let allComponentData = [];

    const componentList = <?= json_encode($component_list) ?>;
    const optionalComponents = ['gpu', 'cooler', 'monitor'];

    const gridDisplay = document.getElementById('component-grid-display');
    const gridTitle = document.getElementById('component-grid-title');
    const gridSearch = document.getElementById('component-search');
    const searchBar = document.getElementById('component-search-bar');
    const gridMessage = document.getElementById('grid-message');
    const summarySidebar = document.getElementById('build-summary-sidebar');
    const addToCartBtn = document.getElementById('add-build-to-cart-btn');
    const addToCartError = document.getElementById('add-to-cart-error');

    // --- Event Listeners ---
    document.addEventListener('DOMContentLoaded', () => {
        summarySidebar.querySelectorAll('.summary-component-row').forEach(row => {
            row.addEventListener('click', () => {
                const key = row.dataset.key;
                const catId = row.dataset.catId;
                loadComponentGrid(key, catId);
            });
        });
        gridSearch.addEventListener('input', debounce(filterComponentGrid, 300));
    });

    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    // --- 1. Wizard: (ฟังก์ชัน applyBestTemplate เหมือนเดิม) ---
    async function applyBestTemplate() {
        const useCase = document.getElementById('use-case-select').value;
        const budget = parseInt(document.getElementById('budget-input').value, 10);
        if (!useCase || !budget) {
            alert('กรุณาเลือกการใช้งานและกรอกงบประมาณ');
            return;
        }
        const suggestBtn = document.getElementById('suggest-spec-btn');
        suggestBtn.disabled = true;
        suggestBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> กำลังค้นหา...';
        try {
            const response = await fetch('fetch_components.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    action: 'get_auto_spec',
                    use_case: useCase,
                    budget: budget
                })
            });
            if (!response.ok) throw new Error('Network response failed');
            const result = await response.json();
            if (result.error) {
                throw new Error(result.error);
            }
            const products = result.products;
            const template_budget = result.template_budget;
            if (products.length === 0) {
                throw new Error('ไม่พบสเปคที่ตรงกับงบประมาณนี้');
            }
            clearBuild();
            products.forEach(prod => {
                const key = prod.component_key;
                if (key && componentList[key]) {
                    const componentData = {
                        id: prod.product_id,
                        name: prod.product_name,
                        price: parseFloat(prod.price),
                        image_url: prod.image_url || 'img/default.jpg'
                    };
                    currentBuild[key] = componentData;
                    updateSidebarRowUI(key, componentData);
                }
            });
            updateSummaryUI();
            loadComponentGrid('cpu', componentList['cpu'].cat_id);
            const budgetDifference = budget - template_budget;
            if (budgetDifference < 0) {
                alert(`งบประมาณของคุณ (${formatCurrency(budget)} บ.) ต่ำกว่าสเปคเริ่มต้น\n\nเราได้จัด "สเปคที่คุ้มค่าและถูกที่สุด" (ราคา ${formatCurrency(template_budget)} บ.) สำหรับการใช้งานนี้ให้ครับ`);
            } else if (budgetDifference > 10000) {
                alert(`จัดสเปคเริ่มต้น (ราคา ${formatCurrency(template_budget)} บ.) ให้เรียบร้อยครับ\n\nคุณยังมีงบประมาณเหลืออีก ${formatCurrency(budgetDifference)} บาท สามารถกด "แก้ไข" เพื่ออัปเกรดส่วนต่างๆ ได้เลยครับ`);
            }
        } catch (error) {
            console.error("Apply template error:", error);
            alert("เกิดข้อผิดพลาดในการโหลดสเปค: " + error.message);
        } finally {
            suggestBtn.disabled = false;
            suggestBtn.innerHTML = '<i class="fas fa-magic"></i> จัดสเปคให้';
        }
    }

    // --- 2. Manual: โหลด Grid (เหมือนเดิม) ---
    async function loadComponentGrid(componentKey, categoryId) {
        summarySidebar.querySelectorAll('.summary-component-row').forEach(r => r.classList.remove('active'));
        document.getElementById(`row-${componentKey}`).classList.add('active');
        currentActiveComponentKey = componentKey;
        gridTitle.innerText = `กำลังโหลด ${componentList[componentKey].name_th}...`;
        gridDisplay.innerHTML = '';
        gridMessage.style.display = 'block';
        gridMessage.innerHTML = '<i class="fas fa-spinner fa-spin fa-3x"></i>';
        searchBar.style.display = 'block';
        gridSearch.value = '';
        try {
            const response = await fetch('fetch_components.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    action: 'get_compatible_components',
                    current_selection: currentBuild,
                    target_category_id: categoryId
                })
            });
            if (!response.ok) throw new Error('Network response failed');
            const components = await response.json();
            if (components.error) {
                gridTitle.innerText = `เกิดข้อผิดพลาด`;
                gridMessage.innerHTML = `<i class="fas fa-times-circle fa-3x" style="color: #dc3545;"></i><br>${components.error}`;
            } else if (components.length === 0) {
                gridTitle.innerText = `เลือก ${componentList[componentKey].name_th}`;
                gridMessage.innerHTML = `<i class="fas fa-exclamation-circle fa-3x" style="color: #ffc107;"></i><br>ไม่พบส่วนประกอบที่เข้ากันได้<br><small>กรุณาตรวจสอบสเปคส่วนอื่น (เช่น CPU/Mainboard)</small>`;
            } else {
                gridTitle.innerText = `เลือก ${componentList[componentKey].name_th} (${components.length} รายการ)`;
                gridMessage.style.display = 'none';
                allComponentData = components;
                renderProductGrid(allComponentData);
            }
        } catch (error) {
            console.error("Fetch grid error:", error);
            gridTitle.innerText = `เกิดข้อผิดพลาด`;
            gridMessage.innerHTML = `<i class="fas fa-times-circle fa-3x" style="color: #dc3545;"></i><br>ไม่สามารถโหลดข้อมูลได้`;
        }
    }

    // --- 3. Render Grid & Filter (เหมือนเดิม) ---
    function renderProductGrid(components) {
        gridDisplay.innerHTML = '';
        components.forEach(comp => {
            const card = document.createElement('div');
            card.className = 'component-card';
            card.innerHTML = `
                    <img src="${comp.image_url || 'img/default.jpg'}" alt="${escapeHTML(comp.product_name)}">
                    <p class="name" title="${escapeHTML(comp.product_name)}">${escapeHTML(comp.product_name)}</p>
                    <p class="price">${formatCurrency(comp.price)} บาท</p>
                    <button class="btn-select-item" 
                        data-id="${comp.product_id}" data-name="${escapeHTML(comp.product_name)}"
                        data-price="${comp.price}" data-image="${comp.image_url || 'img/default.jpg'}">
                        <i class="fas fa-plus"></i> เลือก
                    </button>
                `;
            card.querySelector('.btn-select-item').addEventListener('click', (e) => {
                const data = e.target.dataset;
                handleSelectComponent(data.id, data.name, data.price, data.image);
            });
            gridDisplay.appendChild(card);
        });
    }

    function filterComponentGrid() {
        const searchTerm = gridSearch.value.toLowerCase();
        const filteredComponents = allComponentData.filter(comp =>
            comp.product_name.toLowerCase().includes(searchTerm)
        );
        renderProductGrid(filteredComponents);
    }

    // --- 4. Handle Selection (เหมือนเดิม) ---
    function handleSelectComponent(id, name, price, imageUrl) {
        if (!currentActiveComponentKey) return;
        const componentData = {
            id: parseInt(id),
            name: name,
            price: parseFloat(price),
            image_url: imageUrl
        };
        currentBuild[currentActiveComponentKey] = componentData;
        updateSidebarRowUI(currentActiveComponentKey, componentData);
        updateSummaryUI();
        const componentKeys = Object.keys(componentList);
        const currentIndex = componentKeys.indexOf(currentActiveComponentKey);
        const nextIndex = currentIndex + 1;
        if (nextIndex < componentKeys.length) {
            const nextKey = componentKeys[nextIndex];
            document.getElementById(`row-${nextKey}`).click();
        } else {
            summarySidebar.querySelectorAll('.summary-component-row').forEach(r => r.classList.remove('active'));
            currentActiveComponentKey = null;
            gridTitle.innerText = "จัดสเปคเรียบร้อย!";
            gridDisplay.innerHTML = '';
            gridMessage.innerHTML = `<i class="fas fa-check-circle fa-3x" style="color: #28a745;"></i><br>สเปคของคุณพร้อมแล้ว<br><small>ตรวจสอบราคารวมและเพิ่มลงตะกร้าได้เลย</small>`;
            gridMessage.style.display = 'block';
            searchBar.style.display = 'none';
        }
    }

    function removeComponent(componentKey) {
        delete currentBuild[componentKey];
        const row = document.getElementById(`row-${componentKey}`);
        row.classList.remove('selected');
        row.querySelector('.placeholder').style.display = 'block';
        row.querySelector('.selected-item-details').style.display = 'none';
        updateSummaryUI();
        loadComponentGrid(componentKey, componentList[componentKey].cat_id);
    }

    function clearBuild() {
        Object.keys(componentList).forEach(key => {
            if (currentBuild[key]) {
                delete currentBuild[key];
                const row = document.getElementById(`row-${key}`);
                row.classList.remove('selected');
                row.querySelector('.placeholder').style.display = 'block';
                row.querySelector('.selected-item-details').style.display = 'none';
            }
        });
        updateSummaryUI();
    }

    // --- 5. Update UI Helpers ---
    function updateSidebarRowUI(key, data) {
        const row = document.getElementById(`row-${key}`);
        const selectedDiv = document.getElementById(`selected-${key}`);
        row.classList.add('selected');
        selectedDiv.querySelector('img').src = data.image_url;
        selectedDiv.querySelector('.info .name').innerText = data.name;
        selectedDiv.querySelector('.info .price').innerText = `${formatCurrency(data.price)} บ.`;
        selectedDiv.style.display = 'flex';
        row.querySelector('.placeholder').style.display = 'none';
    }

    function updateSummaryUI() {
        let totalPrice = 0;
        let allRequiredSelected = true;
        Object.keys(componentList).forEach(key => {
            if (currentBuild[key]) {
                totalPrice += currentBuild[key].price;
            } else {
                if (!optionalComponents.includes(key)) {
                    allRequiredSelected = false;
                }
            }
        });
        document.getElementById('total-price').innerText = `${formatCurrency(totalPrice)} บาท`;
        addToCartBtn.disabled = !allRequiredSelected;
    }

    // --- 6. (แก้ไข) Add to Cart (เพิ่มการเช็ก Login) ---
    async function addBuildToCart() {
        // (*** นี่คือโค้ดที่แก้ไขปัญหาข้อ 2 ***)
        if (!IS_USER_LOGGED_IN) {
            openModal('loginModal'); // เปิด Modal Login
            return; // หยุดทำงาน
        }

        addToCartBtn.disabled = true;
        addToCartBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> กำลังเพิ่ม...';
        addToCartError.style.display = 'none';

        const productIds = Object.values(currentBuild).map(comp => comp.id).filter(id => id !== null);
        if (productIds.length === 0) {
            addToCartError.innerText = 'คุณยังไม่ได้เลือกส่วนประกอบใดๆ';
            addToCartError.style.display = 'block';
            addToCartBtn.innerHTML = '<i class="fas fa-cart-plus"></i> เพิ่มลงตะกร้า';
            addToCartBtn.disabled = false;
            return;
        }
        try {
            const response = await fetch('cart_action.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    action: 'add_build',
                    product_ids: productIds
                })
            });
            if (!response.ok) throw new Error('Network response failed');
            const result = await response.json();

            if (result.success) {
                alert('เพิ่มสเปคลงในตะกร้าเรียบร้อยแล้ว!');
                // (แก้ไข) เรียกใช้ฟังก์ชัน updateModalView ที่อยู่ใน cart-scripts.js
                if (typeof updateModalView === 'function') {
                    updateModalView(result.cart.items, result.cart.total_price);
                }
                addToCartBtn.innerHTML = '<i class="fas fa-check"></i> เพิ่มลงตะกร้าแล้ว';
            } else {
                // (แก้ไข) แสดง Error ที่มาจาก server (เช่น "กรุณาเข้าสู่ระบบ")
                addToCartError.innerText = `เกิดข้อผิดพลาด: ${result.message}`;
                addToCartError.style.display = 'block';
                addToCartBtn.innerHTML = '<i class="fas fa-cart-plus"></i> เพิ่มลงตะกร้า';
                addToCartBtn.disabled = false;
            }
        } catch (error) {
            console.error("Add build to cart error:", error);
            addToCartError.innerText = 'เกิดข้อผิดพลาดในการเชื่อมต่อ';
            addToCartError.style.display = 'block';
            addToCartBtn.innerHTML = '<i class="fas fa-cart-plus"></i> เพิ่มลงตะกร้า';
            addToCartBtn.disabled = false;
        }
    }

    // --- Utility Functions ---
    function formatCurrency(number) {
        return new Intl.NumberFormat('th-TH').format(number);
    }

    function escapeHTML(str) {
        if (!str) return '';
        return str.replace(/[&<>"']/g, m => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        } [m]));
    }

    document.addEventListener('DOMContentLoaded', updateSummaryUI);
</script>
<script src="js/cart-scripts.js" defer></script>
</body>

</html>