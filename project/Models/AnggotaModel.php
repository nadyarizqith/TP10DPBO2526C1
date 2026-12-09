<?php
require_once __DIR__ . '/BaseModel.php';

class AnggotaModel extends BaseModel
{
    /** LEFT JOIN karena trainee belum punya grup (id_grup NULL). */
    public function getAll(): array
    {
        return $this->fetchAll(
            'SELECT m.id, m.nama_panggung, m.nama_asli, m.posisi, m.tahun_masuk_trainee, m.status,
                    m.id_grup, g.nama_grup, g.tahun_debut
             FROM anggota m
             LEFT JOIN grup g ON g.id = m.id_grup
             ORDER BY m.status ASC, m.tahun_masuk_trainee ASC, m.id ASC'
        );
    }

    public function getById(int $id): ?array
    {
        return $this->fetchOne('SELECT * FROM anggota WHERE id = :id', [':id' => $id]);
    }

    public function create(string $panggung, string $asli, string $posisi, int $tahunMasuk, string $status, ?int $idGrup): bool
    {
        return $this->run(
            'INSERT INTO anggota (nama_panggung, nama_asli, posisi, tahun_masuk_trainee, status, id_grup)
             VALUES (:panggung, :asli, :posisi, :masuk, :status, :grup)',
            [':panggung' => $panggung, ':asli' => $asli, ':posisi' => $posisi,
             ':masuk' => $tahunMasuk, ':status' => $status, ':grup' => $idGrup]
        );
    }

    public function update(int $id, string $panggung, string $asli, string $posisi, int $tahunMasuk, string $status, ?int $idGrup): bool
    {
        return $this->run(
            'UPDATE anggota
             SET nama_panggung = :panggung, nama_asli = :asli, posisi = :posisi,
                 tahun_masuk_trainee = :masuk, status = :status, id_grup = :grup
             WHERE id = :id',
            [':panggung' => $panggung, ':asli' => $asli, ':posisi' => $posisi,
             ':masuk' => $tahunMasuk, ':status' => $status, ':grup' => $idGrup, ':id' => $id]
        );
    }

    public function delete(int $id): bool
    {
        return $this->run('DELETE FROM anggota WHERE id = :id', [':id' => $id]);
    }
}
