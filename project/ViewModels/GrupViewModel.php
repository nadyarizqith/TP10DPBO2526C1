<?php
require_once __DIR__ . '/BaseViewModel.php';

class GrupViewModel extends BaseViewModel
{
    private GrupModel $model;
    private AgensiModel $agensi;

    public function __construct(GrupModel $model, AgensiModel $agensi)
    {
        $this->model = $model;
        $this->agensi = $agensi;
    }

    public function index(): string
    {
        $rows = $this->model->getAll();
        $rowsHtml = $this->renderRows($rows, 'grup_row', 7, function (array $r) {
            $r['usia_grup'] = max(0, (int) date('Y') - (int) $r['tahun_debut']) . ' tahun';
            return $r;
        });
        $content = $this->bind($this->loadTemplate('grup_list'), ['total' => count($rows)], ['ROWS' => $rowsHtml]);
        return $this->page('Data Grup', $content, 'grup');
    }

    public function form(?int $id = null): ?string
    {
        $data = ['id' => '', 'nama_grup' => '', 'tahun_debut' => '', 'konsep' => '', 'id_agensi' => '',
                 'action' => 'store', 'judul' => 'Tambah Grup', 'submit' => 'Simpan'];
        if ($id !== null) {
            $row = $this->model->getById($id);
            if ($row === null) {
                return null;
            }
            $data = array_merge($data, $row, ['action' => 'update', 'judul' => 'Ubah Grup', 'submit' => 'Perbarui']);
        }
        $options = $this->renderOptions($this->agensi->getAll(), 'id', 'nama_agensi', $data['id_agensi']);
        $content = $this->bind($this->loadTemplate('grup_form'), $data, ['OPTIONS_AGENSI' => $options]);
        return $this->page($data['judul'], $content, 'grup');
    }

    private function validate(array $post): array
    {
        $nama = $this->input($post, 'nama_grup');
        $debut = $this->input($post, 'tahun_debut');
        $konsep = $this->input($post, 'konsep');
        $idAgensi = (int) $this->input($post, 'id_agensi');

        if ($nama === '' || $debut === '' || $konsep === '' || $idAgensi <= 0) {
            return [null, 'Semua kolom wajib diisi.'];
        }
        if (!$this->validYear($debut)) {
            return [null, 'Tahun debut harus berupa tahun yang valid (1990 sampai sekarang).'];
        }
        $agensi = $this->agensi->getById($idAgensi);
        if ($agensi === null) {
            return [null, 'Agensi tidak valid.'];
        }
        if ((int) $debut < (int) $agensi['tahun_berdiri']) {
            return [null, 'Tahun debut tidak boleh lebih awal dari tahun berdiri agensi (' . $agensi['tahun_berdiri'] . ').'];
        }
        return [[$nama, (int) $debut, $konsep, $idAgensi], null];
    }

    public function store(array $post): array
    {
        [$v, $err] = $this->validate($post);
        if ($err) return $this->fail($err);
        return $this->tryRun(fn() => $this->model->create(...$v), 'Grup berhasil ditambahkan.');
    }

    public function update(array $post): array
    {
        $id = (int) ($post['id'] ?? 0);
        if ($this->model->getById($id) === null) return $this->fail('Data tidak ditemukan.');
        [$v, $err] = $this->validate($post);
        if ($err) return $this->fail($err);
        return $this->tryRun(fn() => $this->model->update($id, ...$v), 'Grup berhasil diperbarui.');
    }

    public function delete(array $post): array
    {
        $id = (int) ($post['id'] ?? 0);
        return $this->tryRun(fn() => $this->model->delete($id), 'Grup berhasil dihapus.');
    }
}
