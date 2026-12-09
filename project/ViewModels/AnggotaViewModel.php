<?php
require_once __DIR__ . '/BaseViewModel.php';

class AnggotaViewModel extends BaseViewModel
{
    private const STATUS = ['Trainee', 'Debut'];

    private AnggotaModel $model;
    private GrupModel $grup;

    public function __construct(AnggotaModel $model, GrupModel $grup)
    {
        $this->model = $model;
        $this->grup = $grup;
    }

    public function index(): string
    {
        $rows = $this->model->getAll();
        $rowsHtml = $this->renderRows($rows, 'anggota_row', 7, function (array $r) {
            $masuk = (int) $r['tahun_masuk_trainee'];
            if ($r['status'] === 'Debut' && $r['tahun_debut'] !== null) {
                $lama = max(0, (int) $r['tahun_debut'] - $masuk);
                $ket = 'sebelum debut';
            } else {
                $lama = max(0, (int) date('Y') - $masuk);
                $ket = 'masih berjalan';
            }
            $r['lama_trainee'] = ($lama === 0 ? 'Kurang dari 1 tahun' : $lama . ' tahun') . ' (' . $ket . ')';
            $r['grup_label'] = $r['nama_grup'] ?? 'Belum ada grup';
            $r['status_class'] = strtolower($r['status']);
            return $r;
        });
        $content = $this->bind($this->loadTemplate('anggota_list'), ['total' => count($rows)], ['ROWS' => $rowsHtml]);
        return $this->page('Data Anggota', $content, 'anggota');
    }

    public function form(?int $id = null): ?string
    {
        $data = ['id' => '', 'nama_panggung' => '', 'nama_asli' => '', 'posisi' => '',
                 'tahun_masuk_trainee' => '', 'status' => 'Trainee', 'id_grup' => '',
                 'action' => 'store', 'judul' => 'Tambah Anggota', 'submit' => 'Simpan'];
        if ($id !== null) {
            $row = $this->model->getById($id);
            if ($row === null) {
                return null;
            }
            $row['id_grup'] = $row['id_grup'] ?? '';
            $data = array_merge($data, $row, ['action' => 'update', 'judul' => 'Ubah Anggota', 'submit' => 'Perbarui']);
        }
        $statusItems = array_map(fn($s) => ['v' => $s, 'l' => $s], self::STATUS);
        $raw = [
            'OPTIONS_STATUS' => $this->renderOptions($statusItems, 'v', 'l', $data['status'], false),
            'OPTIONS_GRUP'   => $this->renderOptions($this->grup->getAll(), 'id', 'nama_grup', $data['id_grup'], true, '-- Belum ada grup (Trainee) --'),
        ];
        return $this->page($data['judul'], $this->bind($this->loadTemplate('anggota_form'), $data, $raw), 'anggota');
    }

    private function validate(array $post): array
    {
        $panggung = $this->input($post, 'nama_panggung');
        $asli = $this->input($post, 'nama_asli');
        $posisi = $this->input($post, 'posisi');
        $masuk = $this->input($post, 'tahun_masuk_trainee');
        $status = $this->input($post, 'status');
        $idGrup = (int) $this->input($post, 'id_grup');

        if ($panggung === '' || $asli === '' || $posisi === '' || $masuk === '' || $status === '') {
            return [null, 'Semua kolom wajib diisi (grup hanya wajib untuk anggota berstatus Debut).'];
        }
        if (!$this->validYear($masuk)) {
            return [null, 'Tahun masuk trainee harus berupa tahun yang valid (1990 sampai sekarang).'];
        }
        if (!in_array($status, self::STATUS, true)) {
            return [null, 'Status tidak valid.'];
        }

        if ($status === 'Trainee') {
            $grupId = null; // trainee belum memiliki grup
        } else {
            if ($idGrup <= 0) {
                return [null, 'Anggota berstatus Debut harus memilih grup.'];
            }
            $g = $this->grup->getById($idGrup);
            if ($g === null) {
                return [null, 'Grup tidak valid.'];
            }
            if ((int) $masuk > (int) $g['tahun_debut']) {
                return [null, 'Tahun masuk trainee tidak boleh setelah tahun debut grup (' . $g['tahun_debut'] . ').'];
            }
            $grupId = $idGrup;
        }
        return [[$panggung, $asli, $posisi, (int) $masuk, $status, $grupId], null];
    }

    public function store(array $post): array
    {
        [$v, $err] = $this->validate($post);
        if ($err) return $this->fail($err);
        return $this->tryRun(fn() => $this->model->create(...$v), 'Anggota berhasil ditambahkan.');
    }

    public function update(array $post): array
    {
        $id = (int) ($post['id'] ?? 0);
        if ($this->model->getById($id) === null) return $this->fail('Data tidak ditemukan.');
        [$v, $err] = $this->validate($post);
        if ($err) return $this->fail($err);
        return $this->tryRun(fn() => $this->model->update($id, ...$v), 'Anggota berhasil diperbarui.');
    }

    public function delete(array $post): array
    {
        $id = (int) ($post['id'] ?? 0);
        return $this->tryRun(fn() => $this->model->delete($id), 'Anggota berhasil dihapus.');
    }
}
