<?php
// 1. ตั้งค่าตัวแปรสำหรับ Header
$page_title = "เกี่ยวกับเรา - TechGear Hub";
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
      <li><a href="contact.php"><i class="fas fa-phone-alt"></i> ติดต่อเรา</a></li>
      <li><a href="Aboutme.php"><i class="fas fa-info-circle"></i> เกี่ยวกับเรา</a></li>
      <li><a href="terms.php"><i class="fas fa-file-contract"></i> ข้อกำหนดและเงื่อนไข</a></li>
      <li><a href="privacy.php"><i class="fas fa-shield-alt"></i> นโยบายความเป็นส่วนตัว</a></li>
    </ul>

    <h3>บริการลูกค้า</h3>
    <ul>
      <li><a href="delivery.php"><i class="fas fa-truck"></i> การจัดส่งสินค้า</a></li>
      <li><a href="warranty.php" class="active"><i class="fas fa-clipboard-check"></i> การรับประกันสินค้า</a></li>
      <li><a href="cancel.php"><i class="fas fa-times-circle"></i> การยกเลิกคำสั่งซื้อ</a></li>
      <li><a href="return.php"><i class="fas fa-undo"></i> การคืนสินค้าและการคืนเงิน</a></li>
    </ul>
  </div>

  <!-- Content -->
  <div class="content">
    <h2><i class="fas fa-clipboard-check"></i> การรับประกันสินค้า</h2>

    <p><strong>นโยบายการรับประกันสินค้า</strong></p>
    <p>ที่ <strong>TECHGEAR HUB</strong> เรามุ่งมั่นที่จะจำหน่ายสินค้าที่มีคุณภาพ และรับประกันความพึงพอใจของลูกค้า โดยมีเงื่อนไขการรับประกันดังนี้:</p>

    <h3>1. ระยะเวลารับประกัน</h3>
    <ul>
      <li>อุปกรณ์คอมพิวเตอร์ (เช่น CPU, GPU, RAM): รับประกัน 3 ปี</li>
      <li>อุปกรณ์เสริม (เช่น คีย์บอร์ด, เมาส์, หูฟัง): รับประกัน 1 ปี</li>
      <li>สินค้าโปรโมชั่น: ระยะเวลารับประกันตามที่ระบุในรายละเอียดสินค้า</li>
    </ul>

    <h3>2. เงื่อนไขการรับประกัน</h3>
    <ul>
      <li>สินค้าต้องอยู่ในสภาพสมบูรณ์ ไม่ชำรุดจากการใช้งานผิดวิธี</li>
      <li>ต้องมีใบเสร็จรับเงิน หรือหลักฐานการซื้อจาก TECHGEAR HUB</li>
      <li>ความเสียหายที่เกิดจากอุบัติเหตุ น้ำ ความชื้น ไฟฟ้าลัดวงจร หรือการแก้ไขดัดแปลง ไม่อยู่ในเงื่อนไขการรับประกัน</li>
    </ul>

    <h3>3. ขั้นตอนการเคลมสินค้า</h3>
    <ol>
      <li>ติดต่อฝ่ายบริการลูกค้าของเรา พร้อมแจ้งหมายเลขคำสั่งซื้อ</li>
      <li>จัดส่งสินค้ากลับมายังศูนย์บริการของ TECHGEAR HUB</li>
      <li>ตรวจสอบสินค้า และดำเนินการซ่อมหรือเปลี่ยนสินค้าใหม่ภายใน 7-14 วันทำการ</li>
    </ol>

    <h3>4. การเปลี่ยนหรือซ่อมสินค้า</h3>
    <p>หากสินค้ามีปัญหาภายในระยะเวลารับประกัน TECHGEAR HUB จะเปลี่ยนหรือซ่อมสินค้าโดยไม่คิดค่าใช้จ่ายเพิ่มเติม</p>
  </div>
</div>

<!-- Footer -->
<footer>
  <div class="footer-container">
    <div class="footer-box">
      <h4>TECHGEAR HUB</h4>
      <p>ร้านค้าออนไลน์ที่คุณไว้ใจได้ ศูนย์รวมอุปกรณ์คอมพิวเตอร์และเกมมิ่งครบวงจร</p>
    </div>
    <div class="footer-box">
      <h4>ลิงก์ด่วน</h4>
      <ul>
        <li><a href="Home.php" class="active">หน้าแรก</a></li>
        <li><a href="#">จัดสเปคคอมพิวเตอร์</a></li>
        <li><a href="Aboutme.php">เกี่ยวกับเรา</a></li>
        <li><a href="Contact.php">ติดต่อเรา</a></li>
      </ul>
    </div>
    <div class="footer-box">
      <h4>ติดต่อเรา</h4>
      <p><i class="fas fa-map-marker-alt"></i> กรุงเทพฯ</p>
      <p><i class="fas fa-phone-alt"></i> 02 105 4757</p>
      <p><i class="fas fa-envelope"></i> info@techgearhub.com</p>
    </div>
  </div>
  <div class="footer-bottom">
    © 2025 TECHGEAR HUB | All Rights Reserved
  </div>
</footer>

</body>

</html>