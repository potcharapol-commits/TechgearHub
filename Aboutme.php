<?php
// 1. ตั้งค่าตัวแปรสำหรับ Header
$page_title = "เกี่ยวกับเรา - TechGear Hub";
// (หน้านี้ไม่ต้องใช้ $page_css)
// (หน้านี้ไม่ต้องใช้ $login_redirect_url)

// 2. เรียกใช้ Header
// (ไฟล์นี้จะแสดง <head>, <header>, และ loginModal ให้อัตโนมัติ)
include 'header.php';
?>

<!-- Sidebar + Content -->
<div class="container">
  <div class="sidebar">
    <h3>เกี่ยวกับเรา</h3>
    <ul>
      <li><a href="contact.php"><i class="fas fa-phone-alt"></i> ติดต่อเรา</a></li>
      <li><a href="Aboutme.php" class="active"><i class="fas fa-info-circle"></i> เกี่ยวกับเรา</a></li>
      <li><a href="terms.php"><i class="fas fa-file-contract"></i> ข้อกำหนดและเงื่อนไข</a></li>
      <li><a href="privacy.php"><i class="fas fa-shield-alt"></i> นโยบายความเป็นส่วนตัว</a></li>
    </ul>
    <h3>บริการลูกค้า</h3>
    <ul>
      <li><a href="faq.php"><i class="fas fa-question-circle"></i> คำถามที่พบบ่อย</a></li>
      <li><a href="support.php"><i class="fas fa-life-ring"></i> ศูนย์ช่วยเหลือ</a></li>
    </ul>
  </div>

  <div class="content">
    <h2><i class="fas fa-info-circle"></i> เกี่ยวกับเรา</h2>
    <p><strong>ถ้าคุณชอบคอมพิวเตอร์ เราคือเพื่อนกัน</strong></p>
    <p>TECHGEAR HUB ร้านจำหน่ายอุปกรณ์คอมพิวเตอร์ โน้ตบุ๊ก ซีพียู การ์ดจอ เมนบอร์ด อุปกรณ์ต่อพ่วง และอุปกรณ์ไอทีครบวงจร พร้อมบริการจัดสเปคและให้คำปรึกษาแบบมืออาชีพสำหรับทุกความต้องการของคุณ</p>
    <p>เรามุ่งเน้นคุณภาพสินค้าและบริการหลังการขาย เพื่อให้ลูกค้าทุกท่านได้รับประสบการณ์ที่ดีที่สุดในการเลือกซื้ออุปกรณ์คอมพิวเตอร์และเทคโนโลยีใหม่ ๆ</p>
  </div>
</div>

<?php
// 4. เรียกใช้ Footer
// (ไฟล์นี้จะแสดง <footer> และ <script> ที่ใช้ร่วมกันทั้งหมด)
include 'footer.php';
?>