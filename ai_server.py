import sys
import requests
import json
import io 
from flask import Flask, request, jsonify

# (ตั้งค่า Encoding ให้ Flask)
sys.stdout = io.TextIOWrapper(sys.stdout.buffer, encoding='utf-8')
sys.stderr = io.TextIOWrapper(sys.stderr.buffer, encoding='utf-8') 

# 1. สร้าง Flask App
app = Flask(__name__)

OLLAMA_URL = "http://localhost:11434/api/chat"
MODEL_NAME = "iapp/chinda-qwen3-4b"

# 2. สร้าง Endpoint (ทางเข้า) ชื่อ /chat
@app.route("/chat", methods=["POST"])
def handle_chat():
    try:
        # 3. รับ JSON ที่ PHP ส่งมา
        payload = request.get_json()
        
        if not payload or "messages" not in payload:
            return jsonify({"error": "Invalid payload"}), 400

        # 4. เตรียมข้อมูลส่งให้ Ollama (เหมือนเดิม)
        data = {
            "model": MODEL_NAME, 
            "messages": payload.get("messages"),
            "stream": False 
        }
        
        # 5. เรียก Ollama (ที่พร้อมใช้งานตลอดเวลา)
        response = requests.post(OLLAMA_URL, json=data, timeout=300) 
        response.raise_for_status() 
        json_response = response.json()
        
        # 6. ส่งคำตอบของ AI กลับไปให้ PHP
        ai_reply = json_response.get('message', {}).get('content', 'Error: No content from model')
        return jsonify({"reply": ai_reply})

    except requests.exceptions.ReadTimeout:
        return jsonify({"error": f"Ollama read timed out"}), 504
    except Exception as e:
        return jsonify({"error": f"Python Error: {e}"}), 500

# 7. สั่งให้เซิร์ฟเวอร์รัน
if __name__ == "__main__":
    print("Starting Flask server for AI... (http://localhost:5001)")
    # (เราจะให้มันรันที่ Port 5001)
    app.run(host="127.0.0.1", port=5001, debug=False)