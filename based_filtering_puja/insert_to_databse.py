import mysql.connector
import pandas as pd


def import_csv_to_mysql(csv_path, host="localhost", user="root", password="", database="db_login"):
    try:
        # 1. Baca CSV pakai pandas
        df = pd.read_csv(csv_path)
        # 2. Hapus kolom Nama jika ada (tidak disimpan)
        if 'Nama' in df.columns:
            df = df.drop(columns=['Nama'])

        # 3. Ambil daftar kolom setelah hapus Nama
        headers = df.columns.tolist()

        # Bersihkan nama kolom agar sesuai untuk MySQL
        cleaned_columns = []
        for col in headers:
            new_col = col.strip().replace(" ", "_").replace("&", "dan").replace("/", "_")
            cleaned_columns.append(new_col)

        # Ganti nama kolom di DataFrame agar sesuai dengan tabel
        df.columns = cleaned_columns

        # 4. Koneksi ke MySQL
        conn = mysql.connector.connect(
            host=host,
            user=user,
            password=password,
            database=database
        )
        cursor = conn.cursor()

        # 5. Cek apakah tabel sudah ada
        cursor.execute("SHOW TABLES LIKE 'nilai_mahasiswa'")
        result = cursor.fetchone()

        if not result:
            print("Tabel belum ada, membuat tabel...")
            create_sql = "CREATE TABLE nilai_mahasiswa (id INT AUTO_INCREMENT PRIMARY KEY"

            for col in cleaned_columns:
                if col.lower() == "peminatan":
                    create_sql += f", `{col}` VARCHAR(10)"
                else:
                    create_sql += f", `{col}` VARCHAR(5) NULL"

            create_sql += ");"
            cursor.execute(create_sql)
            conn.commit()
            print("✅ Tabel berhasil dibuat.")
        else:
            print("✅ Tabel sudah ada, langsung insert data.")

        # 6. Insert data dari DataFrame ke MySQL
        placeholders = ", ".join(["%s"] * len(cleaned_columns))
        insert_sql = f"INSERT INTO nilai_mahasiswa ({', '.join([f'`{c}`' for c in cleaned_columns])}) VALUES ({placeholders})"

        # Ubah DataFrame jadi list of tuples
        data = df.fillna("").values.tolist()

        cursor.executemany(insert_sql, data)
        conn.commit()

        print(f"✅ Berhasil insert {cursor.rowcount} baris data dari CSV ke database.")

    except Exception as e:
        print("❌ Error:", e)

    finally:
        try:
            cursor.close()
            conn.close()
        except:
            pass


import_csv_to_mysql(r'C:\xampp\htdocs\rekomendasi\Data Nilai Mahasiswa.csv', host="localhost", user="root", password="", database="db_login")