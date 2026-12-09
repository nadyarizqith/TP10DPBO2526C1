<?php
session_start();

require_once __DIR__ . '/config/database.php';
foreach (['Agensi', 'Grup', 'Anggota', 'Album'] as $name) {
    require_once __DIR__ . "/Models/{$name}Model.php";
    require_once __DIR__ . "/ViewModels/{$name}ViewModel.php";
}

$db = Database::getConnection();
$agensiModel  = new AgensiModel($db);
$grupModel    = new GrupModel($db);
$anggotaModel = new AnggotaModel($db);
$albumModel   = new AlbumModel($db);

$entity = $_GET['entity'] ?? 'grup';
$action = $_GET['action'] ?? 'index';

switch ($entity) {
    case 'agensi':
        $vm = new AgensiViewModel($agensiModel);
        break;
    case 'grup':
        $vm = new GrupViewModel($grupModel, $agensiModel);
        break;
    case 'anggota':
        $vm = new AnggotaViewModel($anggotaModel, $grupModel);
        break;
    case 'album':
        $vm = new AlbumViewModel($albumModel, $grupModel);
        break;
    default:
        http_response_code(404);
        exit('Halaman tidak ditemukan.');
}

function redirect(string $entity, array $result): void
{
    $_SESSION['flash'] = $result;
    header('Location: index.php?entity=' . urlencode($entity));
    exit;
}

// Aksi yang mengubah data hanya boleh lewat POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (in_array($action, ['store', 'update', 'delete'], true)) {
        redirect($entity, $vm->$action($_POST));
    }
    http_response_code(405);
    exit('Aksi tidak diizinkan.');
}

switch ($action) {
    case 'index':
        echo $vm->index();
        break;
    case 'create':
        echo $vm->form();
        break;
    case 'edit':
        $html = $vm->form((int) ($_GET['id'] ?? 0));
        if ($html === null) {
            redirect($entity, ['ok' => false, 'msg' => 'Data tidak ditemukan.']);
        }
        echo $html;
        break;
    default:
        http_response_code(404);
        echo 'Aksi tidak ditemukan.';
}
