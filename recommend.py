# recommend.py
from flask import Flask, request, jsonify
import mysql.connector
import pandas as pd
from sklearn.preprocessing import StandardScaler
from sklearn.metrics.pairwise import cosine_similarity

# --- เชื่อม MySQL และรวมข้อมูลสินค้า (อัปเกรด) ---
def get_products():
    """ดึงข้อมูลสินค้าหลักและรวมกับตารางรายละเอียดเพื่อเพิ่มฟีเจอร์"""
    conn = mysql.connector.connect(
        host="127.0.0.1",
        user="root",
        password="",  # *ใส่รหัสผ่าน MySQL ของคุณที่นี่*
        database="project"
    )
    
    # 1. ดึงข้อมูลหลักจาก Products และ Categories
    query_main = """
        SELECT p.product_id, p.product_name, p.price, c.category_name, p.category_id
        FROM products p
        LEFT JOIN categories c ON p.category_id = c.category_id
    """
    df = pd.read_sql(query_main, conn)
    
    # 2. ดึงรายละเอียด CPU และรวม
    query_cpu = "SELECT product_id, cores_threads, socket_type, default_tdp FROM cpu_details"
    df_cpu = pd.read_sql(query_cpu, conn)
    df = pd.merge(df, df_cpu, on='product_id', how='left')

    # 3. ดึงรายละเอียด VGA และรวม
    query_vga = "SELECT product_id, gpu_series, memory_size, memory_type, memory_interface FROM vga_details"
    df_vga = pd.read_sql(query_vga, conn)
    df = pd.merge(df, df_vga, on='product_id', how='left')

    # 4. ดึงรายละเอียด Mainboard และรวม
    query_mb = "SELECT product_id, cpu_socket, chipset, memory_type FROM mainboard_details"
    df_mb = pd.read_sql(query_mb, conn)
    # เปลี่ยนชื่อคอลัมน์เพื่อไม่ให้ซ้ำกับ CPU/VGA
    df_mb = df_mb.rename(columns={'memory_type': 'mb_memory_type', 'cpu_socket': 'mb_cpu_socket'})
    df = pd.merge(df, df_mb, on='product_id', how='left')
    
    conn.close()
    return df.fillna('') # แทนค่า NaN ด้วย string ว่าง 

# --- โหลดข้อมูลสินค้า ---
products = get_products()

# --- สร้าง feature สำหรับ similarity (อัปเกรด) ---
if products.empty:
    print("ไม่มีข้อมูลสินค้า ❌")
    sim = None
else:
    # 1. กำหนดคอลัมน์ที่เป็น Feature 
    # Numeric (สำหรับ Scaling)
    numeric_features = ['price'] 
    
    # Categorical (สำหรับ One-Hot Encoding)
    categorical_features = [
        'category_name', 'cores_threads', 'socket_type', 'gpu_series', 
        'memory_type', 'mb_cpu_socket', 'chipset', 'memory_interface'
    ]

    # 2. สร้าง One-Hot Encoding จากทุก Feature
    features_list = []
    
    # เก็บ Price ไว้ก่อนเพื่อ Scale ทีหลัง
    features_list.append(products[numeric_features].reset_index(drop=True)) 
    
    for col in categorical_features:
        # ใช้ prefix เพื่อแยกแยะคอลัมน์หลัง One-Hot
        # และใช้ drop_first=True เพื่อป้องกัน Multicollinearity
        features_list.append(pd.get_dummies(products[col], prefix=col, drop_first=True))

    features = pd.concat(features_list, axis=1)

    # 3. Standardization สำหรับ Numeric Features (Price)
    scaler = StandardScaler()
    
    # เปลี่ยนค่า Price ใน DataFrame ให้เป็นค่าที่ Scale แล้ว
    features['price'] = scaler.fit_transform(features[['price']])

    # แปลง DataFrame เป็น Array สำหรับ Cosine Similarity
    X = features.values

    # 4. Similarity Matrix (Core AI Engine)
    sim = cosine_similarity(X)


# --- ฟังก์ชันแนะนำ ---
def recommend(product_id, top_n=3):
    if products.empty or sim is None or product_id not in products['product_id'].values:
        return []

    # หา index ของสินค้านั้น
    idx = products.index[products['product_id'] == product_id][0]
    
    # คำนวณ Score ความคล้ายคลึง
    scores = list(enumerate(sim[idx]))
    
    # เรียงลำดับจากมากไปน้อย
    scores = sorted(scores, key=lambda x: x[1], reverse=True)

    # เอา top_n อันดับถัดไป (ไม่เอา item ตัวเอง)
    # ต้องกรองให้มั่นใจว่าไม่แนะนำสินค้าเดิม
    top = [i for i, s in scores if i != idx][:top_n]
    
    recs = products.iloc[top][['product_id', 'product_name', 'price', 'category_name']]
    return recs.to_dict(orient="records")

# --- สร้าง Flask app ---
app = Flask(__name__)

@app.route("/recommend", methods=["GET"])
def api_recommend():
    product_id = request.args.get("id", type=int)
    n = request.args.get("n", default=3, type=int)

    if not product_id:
        return jsonify({"error": "กรุณาระบุ id"}), 400

    recs = recommend(product_id, top_n=n)
    
    # กรองเอาแต่ product_id และชื่อที่จำเป็นสำหรับ PHP
    simple_recs = [{'product_id': item['product_id']} for item in recs]
    
    return jsonify(simple_recs)

if __name__ == "__main__":
    # WARNING: นี่คือ Development Server สำหรับทดสอบเท่านั้น!
    app.run(debug=True, host="127.0.0.1", port=5000)