import sys
import requests
import json
import io 
import base64 

sys.stdout = io.TextIOWrapper(sys.stdout.buffer, encoding='utf-8')
sys.stderr = io.TextIOWrapper(sys.stderr.buffer, encoding='utf-8') 

OLLAMA_URL = "http://localhost:11434/api/chat"

def get_ai_response(payload_json):
    try:
        messages_array = json.loads(payload_json)
        data = {
            "model": "iapp/chinda-qwen3-4b", 
            "messages": messages_array,
            "stream": False 
        }
        
        # [FIX] เพิ่มเวลารอเป็น 300 วินาที (5 นาที)
        response = requests.post(OLLAMA_URL, json=data, timeout=300) 
        
        response.raise_for_status() 
        json_response = response.json()
        
        print(json_response.get('message', {}).get('content', 'Error: No content from model'))

    except Exception as e:
        print(f"Python Error: {e}", file=sys.stderr)

if __name__ == "__main__":
    try:
        if len(sys.argv) > 1:
            base64_payload = sys.argv[1]
            payload_bytes = base64.b64decode(base64_payload)
            payload_from_php = payload_bytes.decode('utf-8')
            get_ai_response(payload_from_php)
        else:
            print("Error: ไม่ได้รับ payload", file=sys.stderr)
    except Exception as e:
        print(f"Python Main Error: {e}", file=sys.stderr)