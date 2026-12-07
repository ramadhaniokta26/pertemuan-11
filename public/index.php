<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../src/SiswaRepository.php';

use App\SiswaRepository;
use Config\Database;

$pesan = '';
$error = '';
$daftarSiswa = [];

try {
    $pdo = (new Database())->getConnection();
    $repo = new SiswaRepository($pdo);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = $_POST['action'] ?? 'create';

        if ($action === 'create') {
            $nis = trim((string) ($_POST['nis'] ?? ''));
            $nama = trim((string) ($_POST['nama'] ?? ''));
            $kelas = trim((string) ($_POST['kelas'] ?? ''));
            $nilai = (int) ($_POST['nilai'] ?? 0);

            if ($nis === '' || $nama === '' || $kelas === '') {
                $error = 'NIS, Nama, dan Kelas wajib diisi.';
            } elseif ($nilai < 0 || $nilai > 100) {
                $error = 'Nilai harus berada pada rentang 0 sampai 100.';
            } else {
                $repo->create($nis, $nama, $kelas, $nilai);
                $pesan = 'Data siswa berhasil ditambahkan.';
            }
        } elseif ($action === 'delete') {
            $id = (int) ($_POST['id'] ?? 0);
            if ($id > 0) {
                $repo->delete($id);
                $pesan = 'Data siswa berhasil dihapus.';
            }
        }
    }

    $daftarSiswa = $repo->findAll();
} catch (Throwable $e) {
    $error = 'Terjadi kesalahan: ' . $e->getMessage();
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab 11 - Data Siswa (PDO CRUD)</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 820px; margin: 24px auto; padding: 0 16px; }
        form.box { background: #f7f9fc; padding: 16px; border: 1px solid #d0d7de; border-radius: 6px; margin-bottom: 24px; }
        .field { margin-bottom: 12px; }
        label { display: block; font-weight: bold; margin-bottom: 4px; }
        input { width: 100%; padding: 8px; box-sizing: border-box; }
        button { padding: 8px 14px; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #d0d7de; padding: 8px; text-align: left; }
        th { background: #f0f4f8; }
        .ok { color: #1a7f37; margin-bottom: 12px; font-weight: bold; }
        .err { color: #cf222e; margin-bottom: 12px; font-weight: bold; }
    </style>
</head>
<body>
    <h1>Manajemen Data Siswa (PDO)</h1>

    <?php if ($pesan !== ''): ?>
        <div class="ok"><?= e($pesan) ?></div>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
        <div class="err"><?= e($error) ?></div>
    <?php endif; ?>

    <form class="box" method="POST" action="">
        <h2>Tambah Data Siswa</h2>
        <input type="hidden" name="action" value="create">

        <div class="field">
            <label for="nis">NIS</label>
            <input type="text" id="nis" name="nis" required>
        </div>

        <div class="field">
            <label for="nama">Nama Lengkap</label>
            <input type="text" id="nama" name="nama" required>
        </div>

        <div class="field">
            <label for="kelas">Kelas</label>
            <input type="text" id="kelas" name="kelas" required>
        </div>

        <div class="field">
            <label for="nilai">Nilai (0 - 100)</label>
            <input type="number" id="nilai" name="nilai" min="0" max="100" value="0" required>
        </div>

        <button type="submit">Simpan Data</button>
    </form>

    <h2>Daftar Siswa</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NIS</th>
                <th>Nama</th>
                <th>Kelas</th>
                <th>Nilai</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($daftarSiswa)): ?>
                <tr>
                    <td colspan="6">Belum ada data siswa.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($daftarSiswa as $index => $row): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= e((string) $row['nis']) ?></td>
                        <td><?= e((string) $row['nama']) ?></td>
                        <td><?= e((string) $row['kelas']) ?></td>
                        <td><?= e((string) $row['nilai']) ?></td>
                        <td>
                            <form method="POST" action="" style="display:inline;" onsubmit="return confirm('Hapus data ini?');">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                <button type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
