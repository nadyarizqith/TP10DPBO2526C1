<?php
require_once __DIR__ . '/BaseViewModel.php';

class AlbumViewModel extends BaseViewModel
{
    private const JENIS = ['Single', 'Mini Album', 'Full Album'];

    private AlbumModel $model;
    private GrupModel $grup;

    public function __construct(AlbumModel $model, GrupModel $grup)
    {
        $this->model = $model;
        $this->grup = $grup;
    }

    public function index(): string
    {
        $rows = $this->model->getAll();
        $content = $this->bind(
            $this->loadTemplate('album_list'),
            ['total' => count($rows)],
            ['ROWS' => $this->renderRows($rows, 'album_row', 6)]
        );
        return $this->page('Data Album', $content, 'album');
    }

    public function form(?int $id = null): ?string
    {
        $data = ['id' => '', 'judul' => '', 'tahun_rilis' => '', 'jenis' => 'Single', 'id_grup' => '',
                 'action' => 'store', 'judul_form' => 'Tambah Album', 'submit' => 'Simpan'];
        if ($id !== null) {
            $row = $this->model->getById($id);
            if ($row === null) {
                return null;
            }
            $data = array_merge($data, $row, ['action' => 'update', 'judul_form' => 'Ubah Album', 'submit' => 'Perbarui']);
        }
        $jenisItems = array_map(fn($s) => ['v' => $s, 'l' => $s], self::JENIS);
        $raw = [
            'OPTIONS_JENIS' => $this->renderOptions($jenisItems, 'v', 'l', $data['jenis'], false),
            'OPTIONS_GRUP'  => $this->renderOptions($this->grup->getAll(), 'id', 'nama_grup', $data['id_grup']),
        ];
        return $this->page($data['judul_form'], $this->bind($this->loadTemplate('album_form'), $data, $raw), 'album');
    }

    private function validate(array $post): array
    {
        $judul = $this->input($post, 'judul');
        $tahun = $this->input($post, 'tahun_rilis');
        $jenis = $this->input($post, 'jenis');
        $idGrup = (int) $this->input($post, 'id_grup');

        if ($judul === '' || $tahun === '' || $jenis === '' || $idGrup <= 0) {
            return [null, 'Semua kolom wajib diisi.'];
        }
        if (!$this->validYear($tahun)) {
            return [null, 'Tahun rilis harus berupa tahun yang valid (1990 sampai sekarang).'];
        }
        if (!in_array($jenis, self::JENIS, true)) {
            return [null, 'Jenis album tidak valid.'];
        }
        $g = $this->grup->getById($idGrup);
        if ($g === null) {
            return [null, 'Grup tidak valid.'];
        }
        if ((int) $tahun < (int) $g['tahun_debut']) {
            return [null, 'Tahun rilis tidak boleh sebelum tahun debut grup (' . $g['tahun_debut'] . ').'];
        }
        return [[$judul, (int) $tahun, $jenis, $idGrup], null];
    }

    public function store(array $post): array
    {
        [$v, $err] = $this->validate($post);
        if ($err) return $this->fail($err);
        return $this->tryRun(fn() => $this->model->create(...$v), 'Album berhasil ditambahkan.');
    }

    public function update(array $post): array
    {
        $id = (int) ($post['id'] ?? 0);
        if ($this->model->getById($id) === null) return $this->fail('Data tidak ditemukan.');
        [$v, $err] = $this->validate($post);
        if ($err) return $this->fail($err);
        return $this->tryRun(fn() => $this->model->update($id, ...$v), 'Album berhasil diperbarui.');
    }

    public function delete(array $post): array
    {
        $id = (int) ($post['id'] ?? 0);
        return $this->tryRun(fn() => $this->model->delete($id), 'Album berhasil dihapus.');
    }
}
