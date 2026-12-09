<?php
require_once __DIR__ . '/BaseModel.php';

class AlbumModel extends BaseModel
{
    public function getAll(): array
    {
        return $this->fetchAll(
            'SELECT b.id, b.judul, b.tahun_rilis, b.jenis, b.id_grup, g.nama_grup
             FROM album b
             JOIN grup g ON g.id = b.id_grup
             ORDER BY b.tahun_rilis DESC, b.id DESC'
        );
    }

    public function getById(int $id): ?array
    {
        return $this->fetchOne('SELECT * FROM album WHERE id = :id', [':id' => $id]);
    }

    public function create(string $judul, int $tahunRilis, string $jenis, int $idGrup): bool
    {
        return $this->run(
            'INSERT INTO album (judul, tahun_rilis, jenis, id_grup) VALUES (:judul, :tahun, :jenis, :grup)',
            [':judul' => $judul, ':tahun' => $tahunRilis, ':jenis' => $jenis, ':grup' => $idGrup]
        );
    }

    public function update(int $id, string $judul, int $tahunRilis, string $jenis, int $idGrup): bool
    {
        return $this->run(
            'UPDATE album SET judul = :judul, tahun_rilis = :tahun, jenis = :jenis, id_grup = :grup WHERE id = :id',
            [':judul' => $judul, ':tahun' => $tahunRilis, ':jenis' => $jenis, ':grup' => $idGrup, ':id' => $id]
        );
    }

    public function delete(int $id): bool
    {
        return $this->run('DELETE FROM album WHERE id = :id', [':id' => $id]);
    }
}
