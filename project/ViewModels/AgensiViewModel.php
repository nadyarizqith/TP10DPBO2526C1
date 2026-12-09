<?php
require_once __DIR__ . '/BaseViewModel.php';

class AgensiViewModel extends BaseViewModel
{
    private AgensiModel $model;

    public function __construct(AgensiModel $model)
    {
        $this->model = $model;
    }

    public function index(): string
    {
        $rows = $this->model->getAll();
        $content = $this->bind(
            $this->loadTemplate('agensi_list'),
            ['total' => count($rows)],
            ['ROWS' => $this->renderRows($rows, 'agensi_row', 5)]
        );
        return $this->page('Data Agensi', $content, 'agensi');
    }

    public function form(?int $id = null): ?string
    {
        $data = ['id' => '', 'nama_agensi' => '', 'tahun_berdiri' => '', 'kota' => '',
                 'action' => 'store', 'judul' => 'Tambah Agensi', 'submit' => 'Simpan'];
        if ($id !== null) {
            $row = $this->model->getById($id);
            if ($row === null) {
                return null;
            }
            $data = array_merge($data, $row, ['action' => 'update', 'judul' => 'Ubah Agensi', 'submit' => 'Perbarui']);
        }
        return $this->page($data['judul'], $this->bind($this->loadTemplate('agensi_form'), $data), 'agensi');
    }

    private function validate(array $post): array
    {
        $nama = $this->input($post, 'nama_agensi');
        $tahun = $this->input($post, 'tahun_berdiri');
        $kota = $this->input($post, 'kota');
        if ($nama === '' || $tahun === '' || $kota === '') {
            return [null, 'Semua kolom wajib diisi.'];
        }
        if (!$this->validYear($tahun, 1950)) {
            return [null, 'Tahun berdiri harus berupa tahun yang valid (1950 sampai sekarang).'];
        }
        return [[$nama, (int) $tahun, $kota], null];
    }

    public function store(array $post): array
    {
        [$v, $err] = $this->validate($post);
        if ($err) return $this->fail($err);
        return $this->tryRun(fn() => $this->model->create(...$v), 'Agensi berhasil ditambahkan.');
    }

    public function update(array $post): array
    {
        $id = (int) ($post['id'] ?? 0);
        if ($this->model->getById($id) === null) return $this->fail('Data tidak ditemukan.');
        [$v, $err] = $this->validate($post);
        if ($err) return $this->fail($err);
        return $this->tryRun(fn() => $this->model->update($id, ...$v), 'Agensi berhasil diperbarui.');
    }

    public function delete(array $post): array
    {
        $id = (int) ($post['id'] ?? 0);
        return $this->tryRun(fn() => $this->model->delete($id), 'Agensi berhasil dihapus.');
    }
}
