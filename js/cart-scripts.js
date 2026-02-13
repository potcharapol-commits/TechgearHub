/* === TechGear Hub: cart-scripts.js === */

document.addEventListener('DOMContentLoaded', () => {

    // --- ใช้ Event Delegation สำหรับการทำงานใน Modal (ที่โหลดทีหลัง) ---
    const cartModal = document.getElementById('cartModal');
    if (cartModal) {
        cartModal.addEventListener('click', (e) => {
            // 1. จัดการการลบสินค้าใน Modal
            if (e.target.classList.contains('cart-modal-remove-btn')) {
                e.preventDefault();
                const itemId = e.target.dataset.itemId;
                if (confirm('ลบสินค้านี้ออกจากตะกร้า?')) {
                    handleCartAction('remove', itemId);
                }
            }
        });
    }

    // --- ใช้ Event Delegation สำหรับการทำงานในหน้า cart.php ---
    const cartTable = document.querySelector('.cart-table');
    if (cartTable) {
        // 2. จัดการการลบสินค้าในหน้า Cart
        cartTable.addEventListener('click', (e) => {
            if (e.target.closest('.remove-btn')) {
                e.preventDefault();
                const button = e.target.closest('.remove-btn');
                const itemId = button.dataset.itemId;
                if (confirm('ลบสินค้านี้ออกจากตะกร้า?')) {
                    handleCartAction('remove', itemId);
                }
            }
        });

        // 3. จัดการการอัปเดตจำนวนสินค้า
        cartTable.addEventListener('input', (e) => {
            if (e.target.classList.contains('quantity-input')) {
                const input = e.target;
                const itemId = input.dataset.itemId;
                let quantity = parseInt(input.value, 10);

                if (isNaN(quantity) || quantity < 0) {
                    quantity = 0; // ถ้าใส่ 0 หรือค่าติดลบ = ลบ
                }

                // อัปเดต data-quantity บน <tr> เพื่อให้ checkbox คำนวณถูก
                input.closest('tr').dataset.quantity = quantity;

                if (input.updateTimer) {
                    clearTimeout(input.updateTimer);
                }
                input.updateTimer = setTimeout(() => {
                    handleCartAction('update', itemId, quantity);
                }, 500); // รอ 0.5 วินาทีหลังจากหยุดพิมพ์
            }
        });
    }
});

/**
 * ส่งคำสั่ง (action) ไปยัง cart_action.php
 * @param {string} action - 'remove' หรือ 'update'
 * @param {number} itemId - รหัส cart_item_id
 * @param {number} [quantity] - จำนวน (สำหรับ 'update')
 */
async function handleCartAction(action, itemId, quantity = 0) {
    try {
        const response = await fetch('cart_action.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                action: action,
                item_id: parseInt(itemId, 10),
                quantity: parseInt(quantity, 10)
            })
        });

        if (!response.ok) {
            throw new Error('Network response was not ok');
        }

        const result = await response.json();

        if (result.success) {
            // อัปเดต UI ทั้งหมด
            updateModalView(result.cart.items, result.cart.total_price);

            // ตรวจสอบว่ามีฟังก์ชัน updateCartPage อยู่หรือไม่ (เช็กว่าอยู่หน้า cart.php)
            if (typeof updateCartPage === 'function') {
                updateCartPage(action, itemId, result.cart, result.updated_item);
            }
        } else {
            // แสดงข้อความ Error (เช่น ของหมด)
            alert('เกิดข้อผิดพลาด: ' + result.message);
            // ถ้าอัปเดตไม่สำเร็จ ให้โหลดหน้าใหม่เพื่อเอาค่าที่ถูกต้อง
            if (result.reload) {
                location.reload();
            }
        }
    } catch (error) {
        console.error('Failed to update cart:', error);
        alert('ไม่สามารถอัปเดตตะกร้าได้ กรุณาลองใหม่อีกครั้ง');
        location.reload(); // โหลดใหม่เมื่อเกิดข้อผิดพลาด
    }
}

/**
 * อัปเดตหน้าต่างย่อย (Modal)
 * (แก้ไข) ลบ .slice(0, 5) ออก
 */
function updateModalView(items, total_price) {
    const modalItemsContainer = document.getElementById('cart-modal-items');
    const modalTotalSpan = document.getElementById('cart-modal-total');

    if (!modalItemsContainer || !modalTotalSpan) return;

    modalItemsContainer.innerHTML = ''; // ล้างของเก่า

    if (items.length === 0) {
        modalItemsContainer.innerHTML = '<p class="cart-empty-msg">ตะกร้าของคุณว่างเปล่า</p>';
    } else {
        // (แก้ไข) ลบ .slice(0, 5) เพื่อแสดงทั้งหมด
        items.forEach(item => {
            const itemHtml = `
                <div class="cart-modal-item" id="modal-item-${item.cart_item_id}">
                    <img src="${item.image_url || 'img/default.jpg'}" alt="${escapeHTML(item.product_name)}">
                    <div class="cart-modal-item-info">
                        <p title="${escapeHTML(item.product_name)}">${escapeHTML(item.product_name)}</p>
                        <p>จำนวน: ${item.quantity}</p>
                    </div>
                    <span class="cart-modal-item-price">${formatCurrency(item.subtotal)} บ.</span>
                    <button class="cart-modal-remove-btn" data-item-id="${item.cart_item_id}" title="ลบ">&times;</button>
                </div>
            `;
            modalItemsContainer.innerHTML += itemHtml;
        });
    }
    modalTotalSpan.textContent = formatCurrency(total_price);
}

// --- Utility Functions ---

function formatCurrency(number) {
    return new Intl.NumberFormat('th-TH').format(number);
}

function escapeHTML(str) {
    if (!str) return '';
    return str.replace(/[&<>"']/g, function (m) {
        return {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        }[m];
    });
}
