<?php
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Follow.php';

class UserController {
    private $pdo;
    private $userModel;
    private $followModel;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->userModel = new User($pdo);
        $this->followModel = new Follow($pdo);
    }

    public function perfil() {
        session_start();

        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php");
            exit;
        }

        $user = $this->userModel->findById($_SESSION['user_id']);
        $errors = [];
        $success = false;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $nome = trim($_POST['nome']);
            $username = trim($_POST['username']);
            $data_nasc = $_POST['data_nascimento'];
            $genero = $_POST['genero'];

            if ($nome === '' || $username === '' || $data_nasc === '' || $genero === '') {
                $errors[] = "Todos os campos são obrigatórios.";
            }

            $fotoBlob = $user['foto'];
            if (!empty($_FILES['foto']['tmp_name'])) {
                $fotoBlob = file_get_contents($_FILES['foto']['tmp_name']);
            }

            if (empty($errors)) {
                $this->userModel->updateProfile($_SESSION['user_id'], [
                    'nome' => $nome,
                    'username' => $username,
                    'data_nascimento' => $data_nasc,
                    'genero' => $genero,
                    'foto' => $fotoBlob
                ]);

                $success = true;
                $user = $this->userModel->findById($_SESSION['user_id']);
            }
        }

        include __DIR__ . '/../views/user/profile.php';
    }

    public function pesquisa() {
        session_start();

        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php");
            exit;
        }

        $term = trim($_GET['q'] ?? '');
        $resultados = [];

        if ($term !== '') {
            $resultados = $this->userModel->searchUsers($term, $_SESSION['user_id']);
        }

        include __DIR__ . '/../views/user/search.php';
    }
}