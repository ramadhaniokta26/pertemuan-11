<?php

declare(strict_types=1);

namespace App;

use PDO;

class SiswaRepository
{
    public function __construct(
        private PDO $db,
    ) {
    }

    // CREATE
    public function create(string $nis, string $nama, string $kelas, int $nilai): int
    {
        $sql = 'INSERT INTO siswa (nis, nama, kelas, nilai) VALUES (:nis, :nama, :kelas, :nilai)';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':nis' => trim($nis),
            ':nama' => trim($nama),
            ':kelas' => trim($kelas),
            ':nilai' => $nilai,
        ]);

        return (int) $this->db->lastInsertId();
    }

    // READ ALL
    public function findAll(): array
    {
        $stmt = $this->db->query('SELECT id, nis, nama, kelas, nilai, created_at FROM siswa ORDER BY id DESC');
        return $stmt->fetchAll();
    }

    // READ BY ID
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT id, nis, nama, kelas, nilai, created_at FROM siswa WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        return $row !== false ? $row : null;
    }

    // UPDATE
    public function update(int $id, string $nis, string $nama, string $kelas, int $nilai): bool
    {
        $sql = 'UPDATE siswa
                SET nis = :nis, nama = :nama, kelas = :kelas, nilai = :nilai
                WHERE id = :id';
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':id' => $id,
            ':nis' => trim($nis),
            ':nama' => trim($nama),
            ':kelas' => trim($kelas),
            ':nilai' => $nilai,
        ]);
    }

    // DELETE
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM siswa WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}
