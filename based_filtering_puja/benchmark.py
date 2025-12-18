import pandas as pd
from sklearn.model_selection import train_test_split
from sklearn.metrics import accuracy_score, confusion_matrix, classification_report
from sklearn.neighbors import KNeighborsClassifier
import mysql.connector

def get_mapped_scores(peminatan, host="localhost", user="root", password="", database="db_login"):
    try:
        conn = mysql.connector.connect(
            host=host,
            user=user,
            password=password,
            database=database
        )
        cursor = conn.cursor()

        cursor.execute("SHOW COLUMNS FROM nilai_mahasiswa")
        columns = [col[0] for col in cursor.fetchall()]

        query = "SELECT * FROM nilai_mahasiswa WHERE LOWER(peminatan) = %s"
        cursor.execute(query, (peminatan.lower(),))
        rows = cursor.fetchall()

        if not rows:
            print("Tidak ada data untuk peminatan:", peminatan)
            return None

        df = pd.DataFrame(rows, columns=columns)

        mapping = {"A": 4, "B": 3, "C": 2, "D": 1, "E": 0, "": -1, "WEM": "WEM", "SCR": "SCR"}

        df_scores = df.drop(columns=["id"], errors="ignore")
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

# -------------------------
# 1) Load
# -------------------------
df_web = get_mapped_scores('WEM')
df_scr = get_mapped_scores('SCR')

df_all = pd.concat([df_web, df_scr], ignore_index=True)

# Pastikan kolom Peminatan ada
if "Peminatan" not in df_all.columns:
    raise ValueError("Kolom 'Peminatan' tidak ditemukan!")

# Buang baris yang labelnya NaN
df_all = df_all.dropna(subset=["Peminatan"])

# Buang baris yang nilai (fitur) nya semua NaN
df_all = df_all.dropna(how="all")

# -------------------------
# X, y
# -------------------------
y = df_all["Peminatan"]
X = df_all.drop(columns=["Peminatan"])

# Kalau masih ada NaN di X, isi dengan 0 (atau bisa pakai mean)
X = X.fillna(0)

# -------------------------
# 2) Split stratify (contoh 50/50, bisa 0.3)
# -------------------------
test_size = 0.2
X_train, X_test, y_train, y_test = train_test_split(
    X, y, test_size=test_size, stratify=y, random_state=42
)

# -------------------------
# 3) Training KNN
# -------------------------
# k bisa kamu ubah sesuai kebutuhan
knn = KNeighborsClassifier(n_neighbors=3)
knn.fit(X_train, y_train)

# -------------------------
# 4) Prediksi
# -------------------------
preds = knn.predict(X_test)

# -------------------------
# 5) Evaluasi
# -------------------------
accuracy = accuracy_score(y_test, preds)
cm = confusion_matrix(y_test, preds, labels=["WEM", "SCR"])
report = classification_report(y_test, preds, target_names=["WEM", "SCR"], zero_division=0)

print("=== Evaluasi KNN ===")
print(f"Test size fraction: {test_size}")
print(f"Jumlah test samples: {len(X_test)}")
print(f"Accuracy: {accuracy:.4f}\n")
print("Confusion Matrix (baris=actual, kolom=pred):")
print(cm)
print("\nClassification Report:")
print(report)
