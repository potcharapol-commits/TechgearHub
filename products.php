<?php
// (โค้ดเดิมสำหรับดึงหมวดหมู่)
session_start();
include 'db.php';
$cat_sql = "SELECT category_id, category_name FROM categories ORDER BY category_name";
$categories = $conn->query($cat_sql);

// 1. ตั้งค่าตัวแปรสำหรับ Header
$page_title = "สินค้าทั้งหมด - TechGear Hub";
$page_css = "page-specific/products.css"; // <--- (สำคัญ) บอกให้ Header เรียกใช้ไฟล์นี้
// $login_redirect_url = "products.php";

// 2. เรียกใช้ Header
include 'header.php';
?>

<main class="container">
    <aside class="sidebar">
        <h3>หมวดหมู่สินค้า</h3>
        <ul id="category-list">
            <li><a href="#" class="category-link active" data-cat-id="null" onclick="selectCategory(null, this)">สินค้าทั้งหมด</a></li>
            <?php while ($cat = $categories->fetch_assoc()): ?>
                <li><a href="#" class="category-link" data-cat-id="<?= $cat['category_id'] ?>" onclick="selectCategory(<?= $cat['category_id'] ?>, this)"><?= htmlspecialchars($cat['category_name']) ?></a></li>
            <?php endwhile; ?>
        </ul>
    </aside>

    <section class="content">
        <div class="toolbar">
            <h2 id="category-title">สินค้าทั้งหมด</h2>
            <div class="toolbar-controls">
                <div class="filter-dropdown">
                    <button class="filter-trigger">
                        ตัวกรองสินค้า <i class="fas fa-chevron-down"></i>
                    </button>
                    <div class="filter-dropdown-content">
                        <div id="filters-container">
                        </div>
                    </div>
                </div>
                <div id="category-search-container" class="category-search-bar" style="display: none;">
                    <input type="text" id="category-search" placeholder="ค้นหาในหมวดหมู่นี้..." oninput="loadProducts()">
                </div>
                <select id="sort" onchange="loadProducts()">
                    <option value="name_asc">เรียงตามชื่อ ก-ฮ</option>
                    <option value="price_asc">ราคาน้อย → มาก</option>
                    <option value="price_desc">ราคามาก → น้อย</option>
                </select>
            </div>
        </div>
        <div id="product-grid" class="product-grid"></div>
    </section>
</main>

<script>
    // --- Modal Login Script ---
    const userIcon = document.getElementById("userIcon");
    const loginModal = document.getElementById("loginModal");
    const closeModal = document.getElementById("closeModal");
    if (userIcon) {
        userIcon.addEventListener("click", function(event) {
            event.stopPropagation();
            loginModal.style.display = "block";
            document.getElementById("cartModal").style.display = "none";
        });
    }
    if (closeModal) {
        closeModal.addEventListener("click", function() {
            loginModal.style.display = "none";
        });
    }
    // --- Cart Modal Script ---
    const cartIcon = document.getElementById("cartIcon");
    const cartModal = document.getElementById("cartModal");
    if (cartIcon) {
        cartIcon.addEventListener("click", function(event) {
            event.stopPropagation();
            if (cartModal.style.display === "block") {
                cartModal.style.display = "none";
            } else {
                cartModal.style.display = "block";
                loginModal.style.display = "none";
            }
        });
    }
    // --- Global Click Listeners ---
    window.onclick = function(event) {
        if (event.target == loginModal) {
            loginModal.style.display = "none";
        }
        if (event.target != cartModal && !cartModal.contains(event.target) && !cartIcon.contains(event.target)) {
            cartModal.style.display = "none";
        }
    }

    // --- products.php Script ---
    let currentCategory = null;

    function selectCategory(catId, element) {
        event.preventDefault();
        currentCategory = catId;
        const categoryName = element.innerText;
        document.getElementById('category-title').innerText = categoryName;
        document.querySelectorAll('.category-link').forEach(link => link.classList.remove('active'));
        element.classList.add('active');
        const categorySearchContainer = document.getElementById('category-search-container');
        const categorySearchInput = document.getElementById('category-search');
        const filterDropdown = document.querySelector('.filter-dropdown');
        filterDropdown.style.display = 'inline-block';
        if (catId) {
            categorySearchContainer.style.display = 'block';
            document.getElementById('global-search').value = '';
        } else {
            categorySearchContainer.style.display = 'none';
            categorySearchInput.value = '';
        }
        loadFilters(catId);
        loadProducts();
    }

    function loadFilters(catId) {
        const filtersContainer = document.getElementById('filters-container');
        const filterDropdown = document.querySelector('.filter-dropdown');
        filtersContainer.innerHTML = 'กำลังโหลดตัวกรอง...';
        filterDropdown.style.display = 'none'; // ซ่อนปุ่มไว้ก่อน

        if (!catId) {
            filtersContainer.innerHTML = ''; // ถ้าเป็น "สินค้าทั้งหมด" ให้ซ่อน
            return;
        }

        fetch(`get_filter_options.php?category_id=${catId}`)
            .then(res => res.json())
            .then(filters => {
                filtersContainer.innerHTML = ''; // ล้าง "กำลังโหลด..."

                if (Object.keys(filters).length === 0) {
                    filterDropdown.style.display = 'none'; // หมวดหมู่นี้ไม่มีตัวกรอง
                    return;
                }

                filterDropdown.style.display = 'inline-block'; // แสดงปุ่มตัวกรอง

                // สร้าง HTML สำหรับ Checkbox
                for (const column in filters) {
                    const options = filters[column];
                    let optionsHtml = '';

                    options.forEach(value => {
                        optionsHtml += `
                                <label>
                                    <input type="checkbox" name="${column}" value="${value}" onchange="loadProducts()">
                                    ${value}
                                </label>
                            `;
                    });

                    // สร้าง Group
                    const groupHtml = `
                            <div class="filter-group">
                                <h4>${column.replace(/_/g, ' ')}</h4>
                                ${optionsHtml}
                            </div>
                        `;
                    filtersContainer.innerHTML += groupHtml;
                }
            })
            .catch(error => {
                console.error('Error loading filters:', error);
                filtersContainer.innerHTML = '<p>ไม่สามารถโหลดตัวกรองได้</p>';
            });
    }

    function loadProductsOnGlobalSearch() {
        document.querySelectorAll('.category-link').forEach(link => link.classList.remove('active'));
        const allProductsLink = document.querySelector('#category-list li:first-child a');
        allProductsLink.classList.add('active');
        selectCategory(null, allProductsLink);
    }

    function loadProducts() {
        const globalSearch = document.getElementById('global-search').value;
        const categorySearch = document.getElementById('category-search').value;
        const sort = document.getElementById('sort').value;
        let filters = {};
        document.querySelectorAll('#filters-container input:checked').forEach(el => {
            const name = el.name;
            if (!filters[name]) filters[name] = [];
            filters[name].push(el.value);
        });
        let effectiveSearch = '';
        if (currentCategory && categorySearch) {
            effectiveSearch = categorySearch;
        } else if (!currentCategory && globalSearch) {
            effectiveSearch = globalSearch;
        }
        fetch('fetch_products.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    category_id: currentCategory,
                    search: effectiveSearch,
                    sort: sort,
                    filters: filters
                })
            }).then(res => res.json())
            .then(data => {
                const grid = document.getElementById('product-grid');
                grid.innerHTML = '';
                if (data.error) {
                    grid.innerHTML = `<p id="no-product-message">เกิดข้อผิดพลาด: ${data.error}</p>`;
                    return;
                }
                if (data.length === 0) {
                    grid.innerHTML = `<p id="no-product-message">ไม่พบสินค้าที่คุณต้องการ</p>`;
                    return;
                }
                data.forEach(p => {
                    grid.innerHTML += `
                        <a href="product_details.php?product_id=${p.product_id}" class="product-link">
                            <div class="product-item">
                                <img src="${p.image_url || 'img/no-image.png'}" alt="${p.product_name}">
                                <p class="product-name">${p.product_name}</p>
                                <p class="product-price">${Number(p.price).toLocaleString()} บาท</p>
                            </div>
                        </a>
                    `;
                });
            })
            .catch(error => {
                console.error('Error fetching products:', error);
                document.getElementById('product-grid').innerHTML = `<p id="no-product-message">ไม่สามารถโหลดข้อมูลสินค้าได้</p>`;
            });
    }

    function setupFilterDropdown() {
        const filterDropdown = document.querySelector('.filter-dropdown');
        const filterTrigger = document.querySelector('.filter-trigger');
        const filterContent = document.querySelector('.filter-dropdown-content');
        if (filterTrigger) {
            filterTrigger.addEventListener('click', function(event) {
                event.stopPropagation();
                filterContent.classList.toggle('show');
            });
        }
        document.addEventListener('click', function(event) {
            if (filterDropdown && !filterDropdown.contains(event.target) && filterContent) {
                filterContent.classList.remove('show');
            }
        });
    }
    document.addEventListener('DOMContentLoaded', function() {
        const urlParams = new URLSearchParams(window.location.search);
        const catIdFromUrl = urlParams.get('category_id');
        if (catIdFromUrl) {
            const targetLink = document.querySelector(`.category-link[data-cat-id='${catIdFromUrl}']`);
            if (targetLink) {
                setTimeout(() => targetLink.click(), 50);
            } else {
                loadProducts();
            }
        } else {
            loadProducts();
        }
        setupFilterDropdown();
    });
</script>
<script src="js/cart-scripts.js" defer></script>
</body>
<?php
// 4. เรียกใช้ Footer
// (ไฟล์นี้จะแสดง <footer> และ <script> ที่ใช้ร่วมกันทั้งหมด)
include 'footer.php';
?>

</html>