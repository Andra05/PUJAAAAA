import mysql.connector
import pandas as pd

def get_mapped_scores(peminatan, host="localhost", user="root", password="", database="db_login"):
    try:
        # 1. Koneksi ke MySQL
        conn = mysql.connector.connect(
            host=host,
            user=user,
            password=password,
            database=database
        )
        cursor = conn.cursor()

        # 2. Ambil nama kolom tabel nilai_mahasiswa
        cursor.execute("SHOW COLUMNS FROM nilai_mahasiswa")
        columns = [col[0] for col in cursor.fetchall()]

        # 3. Query data berdasarkan peminatan (case insensitive)
        query = "SELECT * FROM nilai_mahasiswa WHERE LOWER(peminatan) = %s"
        cursor.execute(query, (peminatan.lower(),))
        rows = cursor.fetchall()

        # 4. Jika tidak ada data
        if not rows:
            print("Tidak ada data untuk peminatan:", peminatan)
            return None

        # 5. Konversi ke DataFrame
        df = pd.DataFrame(rows, columns=columns)

        # 6. Mapping nilai huruf -> angka
        mapping = {"A": 4, "B": 3, "C": 2, "D": 1, "E": 0,"":-1}

        # Buang kolom non-nilai jika tidak diperlukan
        df_scores = df.drop(columns=["id", "Peminatan"], errors="ignore")

        # Ubah huruf ke angka (gunakan apply + map agar tidak ada warning)
        df_scores = df_scores.apply(lambda col: col.map(lambda x: mapping.get(str(x).upper(), None)))

        return df_scores

    except Exception as e:
        print("Error:", e)
        return None

    finally:
        try:
            cursor.close()
            conn.close()
        except:
            pass