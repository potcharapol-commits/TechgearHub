# app.py
from flask import Flask, request, jsonify
from flask_cors import CORS
import pandas as pd
from sqlalchemy import create_engine
from sklearn.preprocessing import StandardScaler
from sklearn.metrics.pairwise import cosine_similarity

# --- ตั้งค่า DB URI (แก้ user:pass@host/db ถ้าจำเป็น) ---
DB_URI = "mysql+pymysql://root:@localhost/project"

# --- สร้าง engine ---
engine = create_engine(DB_URI)

def load_data():
    query = """
    SELECT p.product_id, p.product_name, p.price, p.stock_quantity, c.category_name,
           (SELECT image_url FROM product_images pi WHERE pi.product_id = p.product_id LIMIT 1) AS image_url
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.category_id
    """
    df = pd.read_sql(query, engine)
    # แปลง price ให้เป็น float เพื่อให้ jsonify ได้ไม่มีปัญหา
    df['price'] = df['price'].astype(float)
    return df

# โหลดครั้งแรก
products = load_data()

# สร้าง matrix สำหรับ similarity (เตรียมการคำนวณครั้งเดียว)
def build_similarity(df):
    cat = pd.get_dummies(df['category_name'])
    features = pd.concat([df[['price']].reset_index(drop=True), cat.reset_index(drop=True)], axis=1)
    scaler = StandardScaler()
    X = scaler.fit_transform(features)
    sim = cosine_similarity(X)
    return sim

sim = build_similarity(products)

def recommend(pid, top_n=3):
    if pid not in products['product_id'].values:
        return []
    idx = products.index[products['product_id'] == pid].tolist()[0]
    scores = list(enumerate(sim[idx]))
    scores = sorted(scores, key=lambda x: x[1], reverse=True)
    # top_n excluding itself
    top_idx = [i for i, s in scores[1:top_n+1]]
    recs = products.iloc[top_idx][['product_id','product_name','category_name','price','image_url']]
    return recs.to_dict(orient='records')

# --- Flask app ---
app = Flask(__name__)
CORS(app)  # ถ้าจะเรียกจากเบราว์เซอร์โดยตรงให้เปิด CORS

@app.route("/recommend", methods=["GET"])
def api_recommend():
    pid = request.args.get('id', type=int)
    n = request.args.get('n', default=4, type=int)
    if not pid:
        return jsonify({'error': 'missing id'}), 400
    recs = recommend(pid, top_n=n)
    return jsonify(recs)

# Optional: endpoint ให้รีโหลดข้อมูลใหม่และคำนวณใหม่ (ใช้เมื่อต้องการอัพเดตหลังเพิ่มสินค้า)
@app.route("/refresh", methods=["POST"])
def api_refresh():
    secret = request.args.get('secret', default='')
    if secret != "YOUR_REFRESH_SECRET":  # เปลี่ยนค่าตามต้องการ
        return jsonify({"error":"unauthorized"}), 401
    global products, sim
    products = load_data()
    sim = build_similarity(products)
    return jsonify({"status":"ok"})

if __name__ == "__main__":
    # สำหรับพัฒนา
    app.run(host="127.0.0.1", port=5000, debug=True)
    # สำหรับใช้งานจริง แนะนำใช้ waitress/production server:
    # from waitress import serve
    # serve(app, host='0.0.0.0', port=5000)
