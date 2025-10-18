<?php
include_once 'koneksi.php';
include_once 'controllers/AuthController.php';
include_once 'controllers/WargaController.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$auth = new AuthController($conn);
$warga = new WargaController($conn);

$action = $_GET['action'] ?? 'login';

switch ($action) {
    case 'login':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $auth->login();
        } else {
            $auth->showLogin();
        }
        break;

    case 'register':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $auth->register();
        } else {
            $auth->showRegister();
        }
        break;

    case 'logout':
        $auth->logout();
        break;
        
    case 'data_warga':
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?action=login');
            exit;
        }

        include 'views/template/header.php';
        include 'views/warga/data.php';
        include 'views/template/footer.php';
        break;

    case 'form_warga':
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?action=login');
            exit;
        }

        include 'views/template/header.php';
        include 'views/warga/form.php';
        include 'views/template/footer.php';
        break;

    case 'edit_warga':
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?action=login');
            exit;
        }

        $id = $_GET['id'] ?? null;
        if ($id) {
            $warga->edit($id);
        } else {
            header('Location: index.php?action=data_warga');
        }
        break;

    case 'store_warga':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $warga->store();
        }
        break;

    case 'update_warga':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $warga->update();
        }
        break;

    case 'delete_warga':
        if (isset($_GET['id'])) {
            $warga->delete($_GET['id']);
        } else {
            header('Location: index.php?action=data_warga');
        }
        break;

    default:
        if (isset($_SESSION['user'])) {
            header('Location: index.php?action=data_warga');
        } else {
            header('Location: index.php?action=login');
        }
        exit;
}
?>
