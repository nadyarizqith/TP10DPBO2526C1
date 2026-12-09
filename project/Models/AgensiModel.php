<?php
require_once __DIR__ . '/BaseModel.php';

class AgensiModel extends BaseModel
{
    public function getAll(): array
    {
        return $this->fetchAll('SELECT * FROM agensi ORDER BY id ASC');
    }

    public function getById(int $id): ?array
    {
        return $this->fetchOne('SELECT * FROM agensi WHERE id = :id', [':id' => $id]);
    }

    public function create(string $nama, int $tahun, string $kota): bool
    {
        return $this->run(
            'INSERT INTO agensi (nama_agensi, tahun_berdiri, kota) VALUES (:nama, :tahun, :kota)',
            [':nama' => $nama, ':tahun' => $tahun, ':kota' => $kota]
        );
    }

    public function update(int $id, string $nama, int $tahun, string $kota): bool
    {
        return $this->run(
            'UPDATE agensi SET nama_agensi = :nama, tahun_berdiri = :tahun, kota = :kota WHERE id = :id',
            [':nama' => $nama, ':tahun' => $tahun, ':kota' => $kota, ':id' => $id]
        );
    }

    public function delete(int $id): bool
    {
        return $this->run('DELETE FROM agensi WHERE id = :id', [':id' => $id]);
    }
}
