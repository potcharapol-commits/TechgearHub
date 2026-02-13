<?php
session_start(); // [FIX] เพิ่มบรรทัดนี้
$page_title = "AI Spec Advisor - TechGear Hub";
// แนะนำให้สร้างไฟล์ CSS ใหม่สำหรับหน้านี้โดยเฉพาะ
$page_css = "page-specific/ai_spec.css";

include 'header.php';
?>

<div class="container ai-chat-container">

    <div class="chat-header">
        <h3>AI Spec Advisor 🤖</h3>
        <p>สอบถามเกี่ยวกับสเปคคอม, ข้อมูลสินค้า, หรือให้เราช่วยเปรียบเทียบได้เลย</p>
    </div>

    <div id="chat-window" class="chat-window">
        <div class="message ai-message">
            <p>สวัสดีครับ! ผมคือ AI Spec Advisor ยินดีให้ความช่วยเหลือครับ คุณสามารถสอบถามข้อมูลสินค้า, ขอคำแนะนำในการจัดสเปค, หรือเปรียบเทียบประสิทธิภาพสินค้าได้เลยครับ</p>
        </div>
    </div>

    <div class="chat-input-area">
        <input type="file" id="file-input" accept="image/*" style="display: none;">
        <label for="file-input" class="chat-btn" id="upload-btn" title="อัปโหลดรูปภาพ">
            📎
        </label>

        <textarea id="chat-input" placeholder="พิมพ์ข้อความของคุณที่นี่..." rows="1"></textarea>

        <button class="chat-btn" id="send-btn" title="ส่งข้อความ">
            ➤
        </button>
    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const chatWindow = document.getElementById('chat-window');
        const chatInput = document.getElementById('chat-input');
        const sendBtn = document.getElementById('send-btn');
        const fileInput = document.getElementById('file-input');
        const uploadBtn = document.getElementById('upload-btn');

        // --- Event Listeners ---

        // 1. คลิกปุ่มส่ง
        sendBtn.addEventListener('click', sendMessage);

        // 2. กด Enter ในช่องแชท
        chatInput.addEventListener('keydown', (e) => {
            // กด Enter (โดยไม่กด Shift) เพื่อส่ง
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault(); // ป้องกันการขึ้นบรรทัดใหม่
                sendMessage();
            }
        });

        // 3. เมื่อมีการเลือกไฟล์รูปภาพ
        fileInput.addEventListener('change', handleImageUpload);

        // --- Core Functions ---

        /**
         * จัดการการส่งข้อความ
         */
        function sendMessage() {
            const messageText = chatInput.value.trim();
            if (messageText === '') return; // ไม่ส่งถ้าข้อความว่าง

            // 1. แสดงข้อความของผู้ใช้
            displayMessage(messageText, 'user');

            // 2. ล้างช่องพิมพ์
            chatInput.value = '';
            chatInput.style.height = 'auto'; // รีเซ็ตความสูง

            // 3. เรียก AI Backend (โดยไม่มีรูปภาพ)
            getAiResponse(messageText, null);
        }

        /**
         * (อัปเดต) จัดการการอัปโหลดรูปภาพ
         */
        function handleImageUpload(event) {
            const file = event.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = (e) => {
                const imageBase64 = e.target.result; // นี่คือ Base64 string

                // 1. สร้าง HTML สำหรับแสดงรูปภาพตัวอย่าง
                const imagePreviewHtml = `
                <p>คุณได้อัปโหลดรูปภาพ:</p>
                <img src="${imageBase64}" alt="Image preview" class="chat-image-preview">
            `;
                // 2. แสดงในหน้าต่างแชท
                displayMessage(imagePreviewHtml, 'user');

                // 3. ส่ง Base64 ของรูปภาพไปให้ AI
                // ส่งชื่อไฟล์เป็นข้อความ และส่ง data ของรูป
                getAiResponse(file.name, imageBase64);
            };
            reader.readAsDataURL(file);

            // รีเซ็ต input file เพื่อให้สามารถอัปโหลดไฟล์เดิมซ้ำได้
            fileInput.value = '';
        }

        /**
         * แสดงข้อความในหน้าต่างแชท
         * @param {string} content - เนื้อหา (ข้อความ หรือ HTML)
         * @param {string} sender - 'user', 'ai', หรือ 'ai-typing'
         */
        function displayMessage(content, sender) {
            const messageElement = document.createElement('div');
            messageElement.classList.add('message', `${sender}-message`);

            // ถ้าเป็นสถานะ "กำลังพิมพ์" ให้ใช้ ID เพื่อลบทีหลังได้
            if (sender === 'ai-typing') {
                messageElement.id = 'typing-indicator';
            }

            messageElement.innerHTML = `<p>${content}</p>`; // ใช้ innerHTML เพื่อให้แสดงรูปภาพได้

            chatWindow.appendChild(messageElement);

            // เลื่อนลงล่างสุด
            scrollToBottom();
        }

        /**
         * เลื่อนหน้าต่างแชทไปล่างสุด
         */
        function scrollToBottom() {
            chatWindow.scrollTop = chatWindow.scrollHeight;
        }

        /**
         * (ใหม่) ฟังก์ชันหลักที่เรียก Backend AI
         * @param {string} messageText - ข้อความที่ผู้ใช้พิมพ์
         * @param {string|null} imageBase64 - รูปภาพที่แปลงเป็น Base64
         */
        async function getAiResponse(messageText, imageBase64 = null) {
            // 1. แสดง "กำลังพิมพ์..."
            displayMessage('กำลังพิมพ์...', 'ai-typing');

            try {
                // 2. ส่งข้อมูลไปที่ ai_handler.php
                const response = await fetch('ai_handler.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        message: messageText,
                        image: imageBase64 // ส่งรูปภาพ (ถ้ามี)
                    })
                });

                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }

                // 3. รับคำตอบ (JSON) กลับมา
                const data = await response.json();
                const aiReply = data.reply; // ดึงข้อความตอบกลับจาก JSON

                // 4. ลบ "กำลังพิมพ์..."
                const typingIndicator = document.getElementById('typing-indicator');
                if (typingIndicator) {
                    typingIndicator.remove();
                }

                // 5. แสดงคำตอบจริงของ AI
                displayMessage(aiReply, 'ai');

            } catch (error) {
                console.error('Error fetching AI response:', error);
                // ลบ "กำลังพิมพ์..."
                const typingIndicator = document.getElementById('typing-indicator');
                if (typingIndicator) {
                    typingIndicator.remove();
                }
                // แสดงข้อความ error
                displayMessage('ขออภัยครับ เกิดข้อผิดพลาดในการเชื่อมต่อเซิร์ฟเวอร์', 'ai');
            }
        }

        // ทำให้ textarea สูงขึ้นอัตโนมัติตามเนื้อหา
        chatInput.addEventListener('input', () => {
            chatInput.style.height = 'auto'; // รีเซ็ต
            chatInput.style.height = (chatInput.scrollHeight) + 'px'; // ตั้งค่าความสูงใหม่
        });
    });
</script>