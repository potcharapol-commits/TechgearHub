<?php
// 1. ตั้งค่าตัวแปรสำหรับ Header
$page_title = "TechGear Hub";
// (หน้านี้ไม่ต้องใช้ $page_css)
// (หน้านี้ไม่ต้องใช้ $login_redirect_url)

// 2. เรียกใช้ Header
// (ไฟล์นี้จะแสดง <head>, <header>, และ loginModal ให้อัตโนมัติ)
include 'header.php';
?>

<!-- Main Content -->
<div class="container">
  <!-- Sidebar -->
  <div class="sidebar">
    <h3>เกี่ยวกับเรา</h3>
    <ul>
      <li><a href="contact.php" class="active"><i class="fas fa-phone-alt"></i> ติดต่อเรา</a></li>
      <li><a href="Aboutme.php"><i class="fas fa-info-circle"></i> เกี่ยวกับเรา</a></li>
      <li><a href="terms.php"><i class="fas fa-file-contract"></i> ข้อกำหนดและเงื่อนไข</a></li>
      <li><a href="privacy.php"><i class="fas fa-shield-alt"></i> นโยบายความเป็นส่วนตัว</a></li>
    </ul>

    <h3>บริการลูกค้า</h3>
    <ul>
      <li><a href="delivery.php"><i class="fas fa-truck"></i> การจัดส่งสินค้า</a></li>
      <li><a href="warranty.php"><i class="fas fa-clipboard-check"></i> การรับประกันสินค้า</a></li>
      <li><a href="cancel.php"><i class="fas fa-times-circle"></i> การยกเลิกคำสั่งซื้อ</a></li>
      <li><a href="return.php"><i class="fas fa-undo"></i> การคืนสินค้าและการคืนเงิน</a></li>
    </ul>
  </div>

  <!-- Content -->
  <div class="content">
    <h2><i class="fas fa-phone-alt"></i> ติดต่อเรา</h2>
    <h3>ช่องทางการติดต่อ</h3>
    <ul>
      <li><strong>บริษัท TechGear Hub จำกัด (สำนักงานใหญ่)</strong></li>
      <li><strong>ที่อยู่:</strong> 123/45 ถนนไอที แขวงเกมมิ่ง เขตดิจิทัล กรุงเทพฯ 10110</li>
      <li><strong>โทรศัพท์:</strong> 02-123-4567</li>
      <li><strong>อีเมล:</strong> info@techgearhub.com</li>
      <li><strong>ไลน์ไอดี:</strong> @techgearhub</li>
    </ul>

    <h3>ช่องทางโซเชียล</h3>
    <ul class="highlight">
      <li>Facebook: <a href="#">TechGearHub</a></li>
      <li>Instagram: <a href="#">@techgearhub_official</a></li>
      <li>Youtube: <a href="#">TechGearHub Channel</a></li>
      <li>Tiktok: <a href="#">@techgearhub</a></li>
    </ul>

    <h3>ติดต่อสอบถามข้อมูลสินค้าเพิ่มเติม</h3>
    <p><strong>อีเมล:</strong> services@techgearhub.com</p>

    <h3>ติดต่อฝ่ายการตลาด</h3>
    <p><strong>อีเมล:</strong> marketing@techgearhub.com</p>
  </div>
</div>

<!-- Footer -->
<footer>
  <div class="footer-container">
    <div class="footer-box">
      <h4>TechGear Hub</h4>
      <p>ร้านค้าออนไลน์ที่คุณไว้ใจได้ ศูนย์รวมอุปกรณ์คอมพิวเตอร์และเกมมิ่งครบวงจร</p>
    </div>
    <div class="footer-box">
      <h4>ลิงก์ด่วน</h4>
      <ul>
        <li><a href="Home.php">หน้าแรก</a></li>
        <li><a href="#">สินค้า</a></li>
        <li><a href="about.php">เกี่ยวกับเรา</a></li>
        <li><a href="contact.php">ติดต่อเรา</a></li>
      </ul>
    </div>
    <div class="footer-box">
      <h4>ติดต่อเรา</h4>
      <p><i class="fas fa-map-marker-alt"></i> 123/45 กรุงเทพฯ</p>
      <p><i class="fas fa-phone-alt"></i> 03 434 5031</p>
      <p><i class="fas fa-envelope"></i> info@techgearhub.com</p>
    </div>
  </div>
  <div class="footer-bottom">
    © 2025 TechGear Hub | All Rights Reserved
  </div>
</footer>

</body>

</html>