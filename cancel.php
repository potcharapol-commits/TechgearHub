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
      <li><a href="contact.php"><i class="fas fa-phone-alt"></i> ติดต่อเรา</a></li>
      <li><a href="Aboutme.php"><i class="fas fa-info-circle"></i> เกี่ยวกับเรา</a></li>
      <li><a href="terms.php"><i class="fas fa-file-contract"></i> ข้อกำหนดและเงื่อนไข</a></li>
      <li><a href="privacy.php"><i class="fas fa-shield-alt"></i> นโยบายความเป็นส่วนตัว</a></li>
    </ul>
    <h3>บริการลูกค้า</h3>
    <ul>
      <li><a href="delivery.php"><i class="fas fa-truck"></i> การจัดส่งสินค้า</a></li>
      <li><a href="warranty.php"><i class="fas fa-clipboard-check"></i> การรับประกันสินค้า</a></li>
      <li><a href="cancel.php" class="active"><i class="fas fa-times-circle"></i> การยกเลิกคำสั่งซื้อ</a></li>
      <li><a href="return.php"><i class="fas fa-undo"></i> การคืนสินค้าและการคืนเงิน</a></li>
    </ul>
  </div>

  <!-- Content -->
  <div class="content">
    <h2><i class="fas fa-times-circle"></i> การยกเลิกการสั่งซื้อสินค้า</h2>

    <p>บริษัทฯ ขอสงวนสิทธิ์ในการยกเลิกรายการสั่งซื้อสินค้าของลูกค้า หากตรวจสอบพบว่า ไม่ตรงตามเงื่อนไขการสั่งซื้อของบริษัทฯ หรือมีเหตุจำเป็นที่บริษัทฯ ไม่สามารถจัดส่งสินค้าได้ตามที่ลูกค้าสั่งซื้อไว้</p>

    <h3>1. กรณีที่สามารถยกเลิกคำสั่งซื้อได้</h3>
    <ul>
      <li>ลูกค้าสามารถยกเลิกคำสั่งซื้อได้หากยังไม่ได้รับการยืนยันการจัดส่งจากบริษัทฯ</li>
      <li>การยกเลิกคำสั่งซื้อต้องทำภายใน 24 ชั่วโมงหลังจากทำรายการสั่งซื้อ</li>
    </ul>

    <h3>2. ขั้นตอนการยกเลิกคำสั่งซื้อ</h3>
    <ol>
      <li>ติดต่อฝ่ายบริการลูกค้าของบริษัทฯ ผ่านทาง <strong>โทรศัพท์ อีเมล หรือแบบฟอร์มติดต่อ</strong></li>
      <li>แจ้งรายละเอียดหมายเลขคำสั่งซื้อและข้อมูลที่เกี่ยวข้อง</li>
      <li>รอการยืนยันการยกเลิกจากเจ้าหน้าที่</li>
    </ol>

    <h3>3. การคืนเงิน (กรณีชำระเงินแล้ว)</h3>
    <p>หากลูกค้าชำระเงินแล้ว และยกเลิกคำสั่งซื้อสำเร็จ บริษัทฯ จะดำเนินการคืนเงินตามเงื่อนไขดังนี้</p>
    <ul>
      <li>การคืนเงินจะโอนผ่านบัญชีธนาคารที่ลูกค้าแจ้งไว้</li>
      <li>ระยะเวลาในการคืนเงินภายใน 7-14 วันทำการ</li>
      <li>บริษัทฯ ขอสงวนสิทธิ์หักค่าธรรมเนียมที่เกี่ยวข้อง (ถ้ามี)</li>
    </ul>

    <h3>4. ข้อสงวนสิทธิ์</h3>
    <p>บริษัทฯ ขอสงวนสิทธิ์ไม่รับยกเลิกคำสั่งซื้อที่ได้จัดส่งสินค้าแล้ว และกรณีดังกล่าวลูกค้าต้องดำเนินการตามนโยบายการคืนสินค้าแทน</p>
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
        <li><a href="Home.php">หน้าแรก</a></li>
        <li><a href="#">สินค้า</a></li>
        <li><a href="Aboutme.php">เกี่ยวกับเรา</a></li>
        <li><a href="contact.php">ติดต่อเรา</a></li>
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