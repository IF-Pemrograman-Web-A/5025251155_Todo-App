<?php
$env = @parse_ini_file(__DIR__ . "/.env", false, INI_SCANNER_RAW);

if ($env === false){
  error_log("File .env tidak ditemukan atau tidak bisa dibaca.");
  http_response_code(500);
  if (defined("API_MODE")){
    header("Content-Type: application/json; charset=utf-8");
    die(json_encode(["status" => "error", "message" => "Konfigurasi server belum lengkap."]));
  }
  die("Konfigurasi server belum lengkap, salin .env.example menjadi .env lalu isi nilainya.");
}

ini_set("display_errors", ($env["APP_DEBUG"] ?? "false") === "true" ? "1" : "0");

$host = $env["DB_HOST"];
$user = $env["DB_USER"];
$pass = $env["DB_PASS"];
$dbname = $env["DB_NAME"];
$apiKey = $env["API_KEY"];

try {
  $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
  $conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
} catch (PDOException $e) {
  error_log("Koneksi database gagal: " . $e->getMessage());
  http_response_code(500);
  if (defined("API_MODE")){
    header("Content-Type: application/json; charset=utf-8");
    die(json_encode(["status" => "error", "message" => "Koneksi ke database gagal."]));
  }
  die("Koneksi ke database gagal, pastikan MySQL sudah berjalan dan file .env sudah benar.");
}

function e($teks){
  return htmlspecialchars((string)$teks, ENT_QUOTES, "UTF-8");
}

function formatTanggal($tanggal){
  return date("d/m/Y", strtotime($tanggal));
}