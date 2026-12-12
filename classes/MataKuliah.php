<?php
declare(strict_types=1);

class MataKuliah
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getAll(): array
    {
        return $this->db->query("SELECT * FROM mata_kuliah ORDER BY nama_mk ASC")->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM mata_kuliah WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(string $kode, string $nama, int $sks): void
    {
        $stmt = $this->db->prepare(
            "INSERT INTO mata_kuliah (kode_mk, nama_mk, sks) VALUES (?, ?, ?)"
        );
        $stmt->execute([$kode, $nama, $sks]);
    }

    public function update(int $id, string $kode, string $nama, int $sks): void
    {
        $stmt = $this->db->prepare(
            "UPDATE mata_kuliah SET kode_mk=?, nama_mk=?, sks=? WHERE id=?"
        );
        $stmt->execute([$kode, $nama, $sks, $id]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare("DELETE FROM mata_kuliah WHERE id = ?");
        $stmt->execute([$id]);
    }

    public function count(): int
    {
        return (int) $this->db->query("SELECT COUNT(*) FROM mata_kuliah")->fetchColumn();
    }
}
