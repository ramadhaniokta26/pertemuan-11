<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/Database.php';

use Config\Database;

$db = (new Database())->getConnection();

// Contoh payload serangan SQL Injection klasik pada kolom input/pencarian:
$payloadInput = "' OR '1'='1";

// 1. VERSI RENTAN (String concatenation langsung ke query)
// Bahaya: input penyerang dapat mengubah struktur logika SQL (mis. tautologi OR '1'='1' atau UNION/DROP)
$sqlRentan = "SELECT id, nis, nama, kelas FROM siswa WHERE nis = '{$payloadInput}'";
echo "[VERSI RENTAN] Query terbentuk:\n{$sqlRentan}\n";
// Jika dijalankan dengan $db->query($sqlRentan), kondisi WHERE menjadi selalu benar
// dan dapat mengembalikan seluruh baris data siswa yang bukan target.

// 2. VERSI AMAN (Prepared Statement / Parameterized Query pada PDO)
// Aman: nilai input diperlakukan murni sebagai data literal, bukan bagian perintah SQL
$sqlAman = 'SELECT id, nis, nama, kelas FROM siswa WHERE nis = :nis';
$stmtAman = $db->prepare($sqlAman);
$stmtAman->execute([':nis' => $payloadInput]);
$hasilAman = $stmtAman->fetchAll();

echo "\n[VERSI PDO AMAN] Query:\n{$sqlAman}\n";
echo "Jumlah baris ditemukan untuk payload '{$payloadInput}': " . count($hasilAman) . "\n";
