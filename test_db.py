import mysql.connector
import pandas as pd

# 1️⃣ เชื่อม MySQL
try:
    conn = mysql.connector.connect(
        host="127.0.0.1",
        user="root",
        password="",  # ใส่รหัสผ่านจริง
        database="project"
    )
    print("เชื่อมต่อ DB สำเร็จ ✅")
except Exception as e:
    print("เชื่อมต่อ DB ล้มเหลว ❌", e)
    exit()

# 2️⃣ ดึงข้อมูลจาก table products
try:
    df = pd.read_sql("SELECT * FROM products", conn)
    print("ดึงข้อมูลสำเร็จ ✅")
except Exception as e:
    print("ดึงข้อมูลล้มเหลว ❌", e)
    exit()

# 3️⃣ แสดงข้อมูล
print(df)
print("จำนวนแถวใน products:", len(df))
