<?php
declare(strict_types=1);

class Nilai
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Encapsulation: validasi nilai dilakukan sebelum data disimpan.
    private function validasiNilai(float $tugas, float $uts, float $uas): void
    {
        foreach ([$tugas, $uts, $uas] as $angka) {
            if ($angka < 0 || $angka > 100) {
                throw new InvalidArgumentException('Setiap nilai harus berada antara 0 sampai 100.');
            }
        }
    }

    public function hitungNilaiAkhir(float $tugas, float $uts, float $uas): float
    {
        $this->validasiNilai($tugas, $uts, $uas);
        return round(($tugas * 0.30) + ($uts * 0.30) + ($uas * 0.40), 2);
    }

    public function tentukanPredikat(float $nilaiAkhir): string
    {
        // Switch-case memenuhi salah satu ketentuan logika UAS.
        switch (true) {
            case $nilaiAkhir >= 85:
                return 'A';
            case $nilaiAkhir >= 75:
                return 'B';
            case $nilaiAkhir >= 65:
                return 'C';
            case $nilaiAkhir >= 50:
                return 'D';
            default:
                return 'E';
        }
    }

    public function getAll(): array
    {
        $sql = "SELECT n.*, m.nim, m.nama, mk.kode_mk, mk.nama_mk
                FROM nilai n
                JOIN mahasiswa m ON n.mahasiswa_id = m.id
                JOIN mata_kuliah mk ON n.mata_kuliah_id = mk.id
                ORDER BY n.id DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM nilai WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(int $mahasiswaId, int $mataKuliahId, float $tugas, float $uts, float $uas): void
    {
        $akhir = $this->hitungNilaiAkhir($tugas, $uts, $uas);
        $predikat = $this->tentukanPredikat($akhir);
        $stmt = $this->db->prepare(
            "INSERT INTO nilai (mahasiswa_id, mata_kuliah_id, nilai_tugas, nilai_uts, nilai_uas, nilai_akhir, predikat)
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([$mahasiswaId, $mataKuliahId, $tugas, $uts, $uas, $akhir, $predikat]);
    }

    public function update(int $id, int $mahasiswaId, int $mataKuliahId, float $tugas, float $uts, float $uas): void
    {
        $akhir = $this->hitungNilaiAkhir($tugas, $uts, $uas);
        $predikat = $this->tentukanPredikat($akhir);
        $stmt = $this->db->prepare(
            "UPDATE nilai SET mahasiswa_id=?, mata_kuliah_id=?, nilai_tugas=?, nilai_uts=?,
             nilai_uas=?, nilai_akhir=?, predikat=? WHERE id=?"
        );
        $stmt->execute([$mahasiswaId, $mataKuliahId, $tugas, $uts, $uas, $akhir, $predikat, $id]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare("DELETE FROM nilai WHERE id = ?");
        $stmt->execute([$id]);
    }

    public function count(): int
    {
        return (int) $this->db->query("SELECT COUNT(*) FROM nilai")->fetchColumn();
    }

    public function rataRata(): float
    {
        return (float) $this->db->query("SELECT COALESCE(AVG(nilai_akhir), 0) FROM nilai")->fetchColumn();
    }
}
