import sys
import os
import json
import joblib
import numpy as np

SKOR_JAWABAN = {
    "A": 4, "B": 3, "C": 2, "D": 1, "E": 0, "": 0 # Jika kosong, anggap E
}

def baca_json_mahasiswa(path_json: str) -> dict:
    """Ubah JSON jawaban → dictionary berisi skor numerik."""
    with open(path_json, "r", encoding="utf-8") as f:
        raw = json.load(f)
    
    data = {}
    for id_key, inner in raw.items():
        jawaban = str(inner.get("value", "")).strip().upper()
        # Konversi nilai huruf ke angka
        skor = SKOR_JAWABAN.get(jawaban, 0) # Default ke 0 (E) jika ada nilai aneh
        data[id_key] = skor

    if not data:
        raise ValueError("Tidak ada jawaban valid dalam file JSON.")
    return data

def jalankan_rekomendasi(path_json: str):
    # --- Lokasi folder model ---
    folder_script = os.path.dirname(os.path.realpath(__file__))
    folder_model = os.path.join(folder_script, '..', 'model_files') 

    # --- Load model, scaler, dan nama fitur ---
    try:
        model_path = os.path.join(folder_model, 'best_knn_model.joblib')
        features_path = os.path.join(folder_model, 'feature_names.joblib')
        
        model = joblib.load(model_path)
        nama_fitur_terlatih = joblib.load(features_path)
        
        print(f"Model dimuat dari {model_path}")
        print(f"Fitur dimuat dari {features_path}")
        
    except FileNotFoundError as e:
        print(f"Error: Tidak dapat menemukan file model. Pastikan file ada di '{folder_model}'")
        print(f"Detail error: {e}")
        sys.exit(1)

    skor_mahasiswa_dict = baca_json_mahasiswa(path_json)
    print(f"Skor input mahasiswa: {skor_mahasiswa_dict}")

    data_input_model = []
    for id_fitur in nama_fitur_terlatih:
        # Ambil skor dari dict. Jika tidak ada di JSON, beri nilai 0
        skor = skor_mahasiswa_dict.get(id_fitur, 0) 
        data_input_model.append(skor)

    # Ubah ke numpy array 2D
    data_array = np.array([data_input_model])
    print(f"Vektor input untuk model: {data_array}")

    # --- 4. Prediksi ---
    rekomendasi = model.predict(data_array)[0]
    probabilitas = model.predict_proba(data_array)[0]
    
    # Ambil kelas (WEM/SCR) dan probabilitasnya
    kelas_model = model.classes_
    prob_dict = {kelas: prob for kelas, prob in zip(kelas_model, probabilitas)}

    print(f"Hasil Rekomendasi: {rekomendasi}")
    print(f"Probabilitas: {prob_dict}")

    # --- Simpan output JSON ---
    path_out = path_json.replace(".json", "_result.json")

    hasil = {
        "recommendation": rekomendasi,
        "probability_web": prob_dict.get('WEM', 0.0),
        "probability_scr": prob_dict.get('SCR', 0.0),
        "used_features": skor_mahasiswa_dict # Kirim kembali skor yang sudah di-mapping
    }
    with open(path_out, "w", encoding="utf-8") as f:
        json.dump(hasil, f, ensure_ascii=False, indent=2)

    print(f"File hasil disimpan di: {path_out}")

if __name__ == "__main__":
    if len(sys.argv) != 2:
        print("Cara pakai:\n  python model.py path_data.json")
        sys.exit(1)
    try:
        jalankan_rekomendasi(sys.argv[1])
    except Exception as e:
        print(f"Error: {e}")
        import traceback
        traceback.print_exc()
        sys.exit(1)