<?php
// Class Mahasiswa - Kelola data mahasiswa
declare(strict_types=1);

class Mahasiswa
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getAll(string $keyword = ''): array
    {
        $sql = "SELECT * FROM mahasiswa
                WHERE nim LIKE :keyword OR nama LIKE :keyword
                ORDER BY nama ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['keyword' => "%{$keyword}%"]);
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM mahasiswa WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(string $nim, string $nama, string $jurusan, string $angkatan): void
    {
        $stmt = $this->db->prepare(
            "INSERT INTO mahasiswa (nim, nama, jurusan, angkatan) VALUES (?, ?, ?, ?)"
        );
        $stmt->execute([$nim, $nama, $jurusan, $angkatan]);
    }

    public function update(int $id, string $nim, string $nama, string $jurusan, string $angkatan): void
    {
        $stmt = $this->db->prepare(
            "UPDATE mahasiswa SET nim=?, nama=?, jurusan=?, angkatan=? WHERE id=?"
        );
        $stmt->execute([$nim, $nama, $jurusan, $angkatan, $id]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare("DELETE FROM mahasiswa WHERE id = ?");
        $stmt->execute([$id]);
    }

    public function count(): int
    {
        return (int) $this->db->query("SELECT COUNT(*) FROM mahasiswa")->fetchColumn();
    }
}
