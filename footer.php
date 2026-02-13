<footer>
    <div class="footer-container">
        <div class="footer-box">
            <h4>เกี่ยวกับเรา</h4>
            <ul>
                <li><a href="Aboutme.php">เกี่ยวกับเรา</a></li>
                <li><a href="contact.php">ติดต่อเรา</a></li>
            </ul>
        </div>
        <div class="footer-box">
            <h4>บริการลูกค้า</h4>
            <ul>
                <li><a href="faq.php">คำถามที่พบบ่อย</a></li>
                <li><a href="support.php">ศูนย์ช่วยเหลือ</a></li>
            </ul>
        </div>
        <div class="footer-box">
            <h4>ติดตามเรา</h4>
            <ul>
                <li><a href="#"><i class="fab fa-facebook-square"></i> Facebook</a></li>
                <li><a href="#"><i class="fab fa-line"></i> Line</a></li>
                <li><a href="#"><i class="fab fa-instagram-square"></i> Instagram</a></li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        &copy; 2025 TECHGEAR HUB. สงวนลิขสิทธิ์
    </div>
</footer>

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
                if (loginModal) loginModal.style.display = "none";
            }
        });
    }

    // --- Global Click Listeners ---
    window.onclick = function(event) {
        if (event.target == loginModal) {
            loginModal.style.display = "none";
        }
        if (event.target != cartModal && !cartModal.contains(event.target) && event.target != cartIcon) {
            cartModal.style.display = "none";
        }
    }

    // --- (สำคัญ) Script สำหรับรับ URL parameter 'show_login' (จาก Home.php) ---
    document.addEventListener('DOMContentLoaded', () => {
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('show_login') === '1') {
            loginModal.style.display = "block";
        }
    });
</script>

<script src="js/cart-scripts.js" defer></script>
</body>

</html>