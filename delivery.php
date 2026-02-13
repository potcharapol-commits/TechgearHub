<?php
// 1. ตั้งค่าตัวแปรสำหรับ Header
$page_title = "TechGear Hub";
// (หน้านี้ไม่ต้องใช้ $page_css)
// (หน้านี้ไม่ต้องใช้ $login_redirect_url)

// 2. เรียกใช้ Header
// (ไฟล์นี้จะแสดง <head>, <header>, และ loginModal ให้อัตโนมัติ)
include 'header.php';
?>

<!-- Main Container -->
<div class="container">
  <!-- Sidebar -->
  <div class="sidebar">
    <h3>เกี่ยวกับเรา</h3>
    <ul>
      <li><a href="contact.php"><i class="fas fa-phone-alt"></i> ติดต่อเรา</a></li>
      <li><a href="Aboutme.php"><i class="fas fa-info-circle"></i> เกี่ยวกับเรา</a></li>
      <li><a href="terms.php"><i class="fas fa-file-contract"></i> ข้อกำหนดและเงื่อนไข</a></li>
      <li><a href="privacy.php"><i class="fas fa-shield-alt"></i> นโยบายความเป็นส่วนตัว</a></li>
    </ul>

    <h3>บริการลูกค้า</h3>
    <ul>
      <li><a href="delivery.php" class="active"><i class="fas fa-truck"></i> การจัดส่งสินค้า</a></li>
      <li><a href="warranty.php"><i class="fas fa-clipboard-check"></i> การรับประกันสินค้า</a></li>
      <li><a href="cancel.php"><i class="fas fa-times-circle"></i> การยกเลิกคำสั่งซื้อ</a></li>
      <li><a href="return.php"><i class="fas fa-undo"></i> การคืนสินค้าและการคืนเงิน</a></li>
    </ul>
  </div>

  <!-- Content -->
  <section class="content">
    <h2><i class="fas fa-truck"></i> ข้อมูลการจัดส่งสินค้า</h2>
    <p>ที่ TECHGEAR HUB เรามุ่งมั่นที่จะทำให้การจัดส่งสินค้าถึงมือลูกค้าอย่างรวดเร็วและปลอดภัย โดยมีรายละเอียดดังนี้:</p>

    <h3>ระยะเวลาในการจัดส่ง</h3>
    <ul>
      <li>กรุงเทพฯ และปริมณฑล: ภายใน 1-3 วันทำการ</li>
      <li>ต่างจังหวัด: ภายใน 3-5 วันทำการ</li>
      <li>พื้นที่ห่างไกล: ภายใน 5-7 วันทำการ</li>
    </ul>

    <h3>ค่าจัดส่ง</h3>
    <ul>
      <li>สั่งซื้อครบ 1,000 บาท ขึ้นไป: <b>จัดส่งฟรี</b></li>
      <li>ยอดสั่งซื้อน้อยกว่า 1,000 บาท: คิดค่าจัดส่งตามขนาดและน้ำหนักสินค้า</li>
    </ul>

    <h3>รูปแบบการจัดส่ง</h3>
    <p>เราทำงานร่วมกับบริษัทขนส่งชั้นนำ เช่น Kerry Express, Flash Express และ ไปรษณีย์ไทย เพื่อให้มั่นใจว่าสินค้าจะถูกส่งถึงคุณอย่างปลอดภัย</p>

    <h3>การติดตามพัสดุ</h3>
    <p>เมื่อสั่งซื้อเรียบร้อย ลูกค้าจะได้รับ <b>รหัสติดตามพัสดุ (Tracking Number)</b> เพื่อใช้ตรวจสอบสถานะการจัดส่งผ่านเว็บไซต์ของบริษัทขนส่ง</p>
  </section>
</div>

<!-- Footer -->
<footer>
  <div class="footer-container">
    <div class="footer-box">
      <h4>เกี่ยวกับเรา</h4>
      <p>TECHGEAR HUB ศูนย์รวมอุปกรณ์ไอทีและแก็ดเจ็ตคุณภาพสูง พร้อมส่งตรงถึงบ้านคุณ</p>
    </div>
    <div class="footer-box">
      <h4>ลิงก์ด่วน</h4>
      <ul>
        <li><a href="privacy.php">นโยบายความเป็นส่วนตัว</a></li>
        <li><a href="terms.php">ข้อกำหนดและเงื่อนไข</a></li>
        <li><a href="delivery.php">ข้อมูลการจัดส่ง</a></li>
      </ul>
    </div>
    <div class="footer-box">
      <h4>ติดต่อเรา</h4>
      <p><i class="fas fa-map-marker-alt"></i> กรุงเทพฯ ประเทศไทย</p>
      <p><i class="fas fa-phone-alt"></i> 086 982 5545</p>
      <p><i class="fas fa-envelope"></i> info@techgearhub.com</p>
    </div>
  </div>
  <div class="footer-bottom">
    <p>&copy; 2025 TECHGEAR HUB - All Rights Reserved.</p>
  </div>
</footer>

</body>

</html>