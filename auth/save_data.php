<?php
session_start();

/* ─────────────────────────────────────────────
 * 1. Nama & lokasi file sementara
 * ──────────────────────────────────────────── */
$sessionId = preg_replace('/[^A-Za-z0-9]/', '', session_id());
$timestamp = date("Ymd_His");

$authDir = realpath(__DIR__ . "/../auth");
if ($authDir === false) {
    http_response_code(500);
    echo json_encode(["status"=>"error","message"=>"Folder auth tidak ditemukan."]);
    exit;
}

$inputPath  = $authDir . DIRECTORY_SEPARATOR . "{$sessionId}_{$timestamp}.json";
$outputPath = str_replace(".json", "_result.json", $inputPath);

/* ─────────────────────────────────────────────
 * 2. Terima & simpan payload dari client
 * ──────────────────────────────────────────── */
$payload = file_get_contents("php://input");
$data    = json_decode($payload, true);

if (!is_array($data)) {
    http_response_code(400);
    echo json_encode(["status"=>"error","message"=>"Data JSON tidak valid."]);
    exit;
}

if (file_put_contents($inputPath, json_encode($data, JSON_PRETTY_PRINT)) === false) {
    http_response_code(500);
    echo json_encode(["status"=>"error","message"=>"Gagal menyimpan file input."]);
    exit;
}

/* ─────────────────────────────────────────────
 * 3. Jalankan model Python
 * ──────────────────────────────────────────── */
// $pythonExe = '"C:\Users\finor\AppData\Local\Programs\Python\Python313\python.exe"'; // sesuaikan lokasi Python
$pythonExe = 'C:\\Users\\andra\\AppData\\Local\\Python\\bin\\python.exe';
$modelPath = realpath(__DIR__ . '/../based_filtering_puja/model.py');
if (!$modelPath) {
    http_response_code(500);
    echo json_encode(["status"=>"error","message"=>"model.py tidak ditemukan."]);
    exit;
}

chdir(dirname($modelPath));
$cmd = "\"$pythonExe\" \"$modelPath\" \"$inputPath\" 2>&1";
$pyOutput = shell_exec($cmd);

/* ─────────────────────────────────────────────
 * 4. Jika sukses → kirim hasil & simpan ke DB
 * ──────────────────────────────────────────── */
if (file_exists($outputPath)) {
    $resultJson = file_get_contents($outputPath);

    /* ===== SIMPAN KE DATABASE db_login ===== */
    if (isset($_SESSION['user']['email'])) {
        $email   = $_SESSION['user']['email'];
        $tanggal = date('Y-m-d H:i:s');

        try {
            $pdo = new PDO(
                "mysql:host=localhost;dbname=db_login;charset=utf8mb4",
                "root",
                ""      // ganti password MySQL jika ada
            );
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $stmt = $pdo->prepare(
                "INSERT INTO hasil_rekomendasi (email, tanggal, hasil_json)
                 VALUES (:email, :tanggal, :hasil)"
            );
            $stmt->execute([
                ":email"   => $email,
                ":tanggal" => $tanggal,
                ":hasil"   => $resultJson
            ]);
        } catch (PDOException $e) {
            // log internal, tetapi jangan hentikan alur utama
            error_log("DB insert error: " . $e->getMessage());
        }
    }

    /* ===== Kirim hasil ke klien ===== */
    header('Content-Type: application/json');
    echo $resultJson;

    /* ===== Bersihkan file sementara ===== */
    @unlink($inputPath);
    @unlink($outputPath);
} else {
    http_response_code(500);
    echo json_encode([
        "status"   => "error_python",
        "message"  => "Model GAGAL dijalankan. Cek output Python.",
        "cmd"      => $cmd,         // Perintah yang dijalankan
        "pyOutput" => $pyOutput    // Ini berisi pesan error dari Python
    ]);
}
