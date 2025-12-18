import sys
import os
import json
import pandas as pd
import prepro
from sklearn.metrics.pairwise import cosine_similarity
from sklearn.preprocessing import MinMaxScaler

# --------------------------------------------------
# 1. Peta skor jawaban → angka
# --------------------------------------------------
SKOR_JAWABAN = {
    "Setuju": 1,
    "Netral": 0,
    "Tidak setuju": -1,
    # Tambahan kalau pakai nilai huruf
    "A": 4, "B": 3, "C": 2, "D": 1, "E": 0,"":-1
}

# --------------------------------------------------
# 2. Fungsi utilitas
# --------------------------------------------------
def ambil_id(kolom_excel: str) -> str:
    """Ambil ID (teks setelah ':') dari nama kolom Excel."""
    return kolom_excel.split(":")[-1].strip()

def baca_json_mahasiswa(path_json: str) -> pd.Series:
    """Ubah JSON jawaban → pandas Series berisi skor numerik."""
    with open(path_json, "r", encoding="utf-8") as f:
        raw = json.load(f)

    data = {}
    for id_key, inner in raw.items():
        jawaban = str(inner.get("value", "")).strip()
        if jawaban in ( "0", "null", "None"):
            continue
        # Konversi ke angka
        if jawaban in SKOR_JAWABAN:
            skor = SKOR_JAWABAN[jawaban]
        else:
            try:
                skor = float(jawaban)
            except ValueError:
                continue
        data[id_key] = skor

    if not data:
        raise ValueError("Tidak ada jawaban valid dalam file JSON.")
    return pd.Series(data, name="mahasiswa")

# --------------------------------------------------
# 3. Fungsi utama rekomendasi
# --------------------------------------------------
def jalankan_rekomendasi(path_json: str):
    # --- Lokasi skrip & file Excel ---
    folder_script = os.path.dirname(os.path.realpath(__file__))
    # path_web = os.path.join(folder_script, "web.xlsx")
    # path_scr = os.path.join(folder_script, "sistem_cerdas.xlsx")

    # --- Baca dataset master ---
    df_web = prepro.get_mapped_scores('WEM')
    df_scr = prepro.get_mapped_scores('SCR')

    # --- Peta id → nama kolom Excel ---
    id2col = {ambil_id(col): col for col in df_web.columns}

    # --- Baca jawaban mahasiswa ---
    s_mhs = baca_json_mahasiswa(path_json)
    print(s_mhs)
    # --- Pilih fitur yang valid (tersedia di Excel + dijawab) ---
    fitur_ids = [i for i in s_mhs.index if i in id2col]
    if not fitur_ids:
        raise ValueError("Tidak ada ID pada JSON yang cocok dengan kolom Excel.")

    kolom_excel = [id2col[i] for i in fitur_ids]

    # --- Tampilkan fitur yang dipakai ---
    print("\n Fitur yang digunakan:")
    for kol in kolom_excel:
        print(" •", kol)

    # --- Susun DataFrame subset ---
    df_web_sub = df_web[kolom_excel]
    df_scr_sub = df_scr[kolom_excel]
    df_mhs = pd.DataFrame([s_mhs[fitur_ids].tolist()], columns=kolom_excel)

    # --- Normalisasi min‑max bersama ---
    gabung = pd.concat([df_web_sub, df_scr_sub, df_mhs], ignore_index=True)
    scaler = MinMaxScaler()
    gabung_scaled = scaler.fit_transform(gabung)

    n_web = len(df_web)
    n_scr = len(df_scr)
    v_web = gabung_scaled[:n_web]
    v_scr = gabung_scaled[n_web:n_web + n_scr]
    v_mhs = gabung_scaled[-1].reshape(1, -1)

    profil_web = v_web.mean(axis=0)
    profil_scr = v_scr.mean(axis=0)

    sim_web = cosine_similarity(v_mhs, [profil_web])[0][0]
    sim_scr = cosine_similarity(v_mhs, [profil_scr])[0][0]
    rekom    = "WEM" if sim_web > sim_scr else "SCR"
    if sim_scr == sim_web:
        rekom = "WEM/SCR"

    # --- Cetak hasil ---
    print(f"\n Similarity Web (WEM): {sim_web:.4f}")
    print(f" Similarity SCR      : {sim_scr:.4f}")
    print(f" Rekomendasi         : {rekom}")

    # --- Simpan output JSON di folder yang sama dgn input JSON ---
    folder_json = os.path.dirname(os.path.abspath(path_json))
    nama_json   = os.path.splitext(os.path.basename(path_json))[0]
    path_out    = os.path.join(folder_json, f"{nama_json}_result.json")

    # Buat dictionary fitur yang digunakan dengan nilai asli (bukan hasil normalisasi)
    used_features_dict = {}

    for id_, col_excel in zip(fitur_ids, kolom_excel):
        nilai = s_mhs.get(id_)
        if nilai is None:
            continue

        pertanyaan = col_excel.split(":", 1)[0].strip()

        # Konversi nilai ke int biasa
        used_features_dict[pertanyaan] = int(nilai)

    hasil = {
        "similarity_web": sim_web,
        "similarity_scr": sim_scr,
        "recommendation": rekom,
        "used_features": used_features_dict  # ← dict
    }
    with open(path_out, "w", encoding="utf-8") as f:
        json.dump(hasil, f, ensure_ascii=False, indent=2)

    print(f"\n File hasil disimpan di: {path_out}")

# --------------------------------------------------
# 4. Eksekusi via CLI
# --------------------------------------------------
if __name__ == "__main__":
    if len(sys.argv) != 2:
        print("Cara pakai:\n  python rekomendasi.py path_data.json")
        sys.exit(1)
    try:
        jalankan_rekomendasi(sys.argv[1])
    except Exception as e:
        print(" Error:", e)
        sys.exit(1)
