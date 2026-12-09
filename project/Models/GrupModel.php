<?php
require_once __DIR__ . '/BaseModel.php';

class GrupModel extends BaseModel
{
    public function getAll(): array
    {
        return $this->fetchAll(
            'SELECT g.id, g.nama_grup, g.tahun_debut, g.konsep, g.id_agensi, a.nama_agensi,
                    (SELECT COUNT(*) FROM anggota m WHERE m.id_grup = g.id) AS jumlah_anggota
             FROM grup g
             JOIN agensi a ON a.id = g.id_agensi
             ORDER BY g.tahun_debut ASC, g.id ASC'
        );
    }

    public function getById(int $id): ?array
    {
        return $this->fetchOne('SELECT * FROM grup WHERE id = :id', [':id' => $id]);
    }

    public function create(string $nama, int $tahunDebut, string $konsep, int $idAgensi): bool
    {
        return $this->run(
            'INSERT INTO grup (nama_grup, tahun_debut, konsep, id_agensi) VALUES (:nama, :debut, :konsep, :agensi)',
            [':nama' => $nama, ':debut' => $tahunDebut, ':konsep' => $konsep, ':agensi' => $idAgensi]
        );
    }

    public function update(int $id, string $nama, int $tahunDebut, string $konsep, int $idAgensi): bool
    {
        return $this->run(
            'UPDATE grup SET nama_grup = :nama, tahun_debut = :debut, konsep = :konsep, id_agensi = :agensi WHERE id = :id',
            [':nama' => $nama, ':debut' => $tahunDebut, ':konsep' => $konsep, ':agensi' => $idAgensi, ':id' => $id]
        );
    }

    public function delete(int $id): bool
    {
        return $this->run('DELETE FROM grup WHERE id = :id', [':id' => $id]);
    }
}
