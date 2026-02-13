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
      <li><a href="warranty.php"><i class="fas fa-clipboard-check"></i> การรับประกันสินค้า</a></li>
      <li><a href="cancel.php"><i class="fas fa-times-circle"></i> การยกเลิกคำสั่งซื้อ</a></li>
      <li><a href="return.php" class="active"><i class="fas fa-undo"></i> การคืนสินค้าและการคืนเงิน</a></li>
    </ul>
  </div>

  <!-- Content -->
  <div class="content">
    <h2><i class="fas fa-undo"></i> การคืนสินค้าและการคืนเงิน</h2>

    <p>บริษัทฯ มีนโยบายการคืนสินค้าและการคืนเงินเพื่อความพึงพอใจสูงสุดของลูกค้า โดยมีเงื่อนไขดังต่อไปนี้</p>

    <h3>1. เงื่อนไขการคืนสินค้า</h3>
    <ul>
      <li>สินค้าต้องอยู่ในสภาพสมบูรณ์ ไม่ถูกแกะ ไม่ชำรุด และอยู่ในบรรจุภัณฑ์เดิม</li>
      <li>ต้องมีใบเสร็จรับเงินหรือหลักฐานการซื้อที่ออกโดยบริษัทฯ</li>
      <li>สามารถคืนสินค้าได้ภายใน 7 วันนับจากวันที่ได้รับสินค้า</li>
      <li>สินค้าประเภทซอฟต์แวร์, สินค้าดิจิทัล หรือสินค้าสั่งพิเศษ ไม่สามารถคืนได้</li>
    </ul>

    <h3>2. ขั้นตอนการคืนสินค้า</h3>
    <ol>
      <li>ติดต่อฝ่ายบริการลูกค้าเพื่อแจ้งความประสงค์ในการคืนสินค้า</li>
      <li>จัดส่งสินค้ากลับมาพร้อมหลักฐานการซื้อ</li>
      <li>เจ้าหน้าที่ตรวจสอบความถูกต้องและความสมบูรณ์ของสินค้า</li>
    </ol>

    <h3>3. การคืนเงิน</h3>
    <p>เมื่อบริษัทฯ ได้รับและตรวจสอบสินค้าเรียบร้อยแล้ว จะดำเนินการคืนเงินให้ลูกค้าตามเงื่อนไขดังนี้</p>
    <ul>
      <li>การคืนเงินจะทำผ่านบัญชีธนาคารหรือวิธีการชำระเงินที่ลูกค้าใช้ในการสั่งซื้อ</li>
      <li>ระยะเวลาในการคืนเงินอยู่ที่ 7-14 วันทำการ</li>
      <li>บริษัทฯ ขอสงวนสิทธิ์ในการหักค่าธรรมเนียมที่เกี่ยวข้อง (ถ้ามี)</li>
    </ul>

    <h3>4. ข้อสงวนสิทธิ์</h3>
    <p>บริษัทฯ ขอสงวนสิทธิ์ในการปฏิเสธการคืนสินค้า หากไม่เป็นไปตามเงื่อนไขที่กำหนด</p>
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
  <div class="footer-bottom">© 2025 TECHGEAR HUB | All Rights Reserved</div>
</footer>

</body>

</html>