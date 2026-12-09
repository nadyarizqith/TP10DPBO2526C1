<?php
/**
 * Base ViewModel: memuat template .html murni, mengikat (bind) data ke
 * placeholder {{...}}, dan menyanitasi dengan htmlspecialchars.
 */
abstract class BaseViewModel
{
    private const NAV = ['grup', 'anggota', 'album', 'agensi'];

    protected function loadTemplate(string $name): string
    {
        $path = __DIR__ . '/../Views/' . $name . '.html';
        $html = file_get_contents($path);
        if ($html === false) {
            throw new RuntimeException("Template tidak ditemukan: $name");
        }
        return $html;
    }

    protected function e($value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }

    /**
     * $data -> nilai di-escape, placeholder {{key}}
     * $raw  -> HTML hasil render ViewModel (tidak di-escape), placeholder {{KEY}}
     * Satu kali penggantian (strtr) agar isi data user yang kebetulan
     * mengandung "{{...}}" tidak ikut diganti.
     */
    protected function bind(string $tpl, array $data, array $raw = []): string
    {
        $map = [];
        foreach ($data as $k => $v) {
            $map['{{' . $k . '}}'] = $this->e($v);
        }
        foreach ($raw as $k => $v) {
            $map['{{' . $k . '}}'] = (string) $v;
        }
        return strtr($tpl, $map);
    }

    protected function renderRows(array $rows, string $rowTemplate, int $colspan, ?callable $extra = null): string
    {
        if (empty($rows)) {
            return $this->bind($this->loadTemplate('empty_row'), ['colspan' => $colspan]);
        }
        $tpl  = $this->loadTemplate($rowTemplate);
        $html = '';
        $no   = 1;
        foreach ($rows as $row) {
            $row['no'] = $no++;
            if ($extra !== null) {
                $row = $extra($row);
            }
            $html .= $this->bind($tpl, $row);
        }
        return $html;
    }

    protected function renderOptions(array $items, string $valueKey, string $labelKey, $selected = null,
                                     bool $placeholder = true, string $placeholderLabel = '-- Pilih --'): string
    {
        $tpl  = $this->loadTemplate('option');
        $html = '';
        if ($placeholder) {
            $html .= $this->bind($tpl, ['value' => '', 'label' => $placeholderLabel], ['SELECTED' => '']);
        }
        foreach ($items as $item) {
            $isSel = ((string) $item[$valueKey] === (string) $selected) ? 'selected' : '';
            $html .= $this->bind(
                $tpl,
                ['value' => $item[$valueKey], 'label' => $item[$labelKey]],
                ['SELECTED' => $isSel]
            );
        }
        return $html;
    }

    protected function page(string $title, string $content, string $active): string
    {
        $raw = ['CONTENT' => $content, 'FLASH' => $this->renderFlash()];
        foreach (self::NAV as $n) {
            $raw['NAV_' . strtoupper($n)] = ($n === $active) ? 'active' : '';
        }
        return $this->bind($this->loadTemplate('layout'), ['TITLE' => $title], $raw);
    }

    private function renderFlash(): string
    {
        if (empty($_SESSION['flash'])) {
            return '';
        }
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $this->bind($this->loadTemplate('flash'), [
            'type'    => $flash['ok'] ? 'ok' : 'error',
            'message' => $flash['msg'],
        ]);
    }

    protected function tryRun(callable $fn, string $okMsg): array
    {
        try {
            $fn();
            return ['ok' => true, 'msg' => $okMsg];
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                return ['ok' => false, 'msg' => 'Aksi ditolak: data masih dipakai oleh data lain (relasi foreign key).'];
            }
            return ['ok' => false, 'msg' => 'Terjadi kesalahan pada database.'];
        }
    }

    protected function fail(string $msg): array
    {
        return ['ok' => false, 'msg' => $msg];
    }

    protected function input(array $post, string $key): string
    {
        return trim((string) ($post[$key] ?? ''));
    }

    /** Tahun valid: angka 4 digit antara $min dan tahun berjalan. */
    protected function validYear(string $value, int $min = 1990): bool
    {
        return ctype_digit($value) && (int) $value >= $min && (int) $value <= (int) date('Y');
    }
}
