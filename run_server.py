# run_server.py (แยกไฟล์แนะนำ)
from waitress import serve
from app import app  # สมมติ app อยู่ใน app.py และ export Flask app

if __name__ == "__main__":
    serve(app, host='0.0.0.0', port=5000)
