<?php
require_once __DIR__ . '/../models/User.php';

class AuthController {
    private $pdo;
    private $userModel;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->userModel = new User($pdo);
    }

    public function login() {
        session_start();
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email']);
            $senha = $_POST['senha'];

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = "E-mail inválido.";
            }

            $user = $this->userModel->findByEmail($email);

            if (!$user || !password_verify($senha, $user['senha'])) {
                $errors[] = "E-mail ou senha incorretos.";
            }

            if (empty($errors)) {
                $_SESSION['user_id'] = $user['id'];
                header("Location: feed.php");
                exit;
            }
        }

        $old = ['email' => $_POST['email'] ?? ''];
        include __DIR__ . '/../views/auth/login.php';
    }

    public function register() {
        session_start();
        $errors = [];
        $old = $_POST;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $nome = trim($_POST['nome']);
            $username = trim($_POST['username']);
            $email = trim($_POST['email']);
            $senha = $_POST['senha'];
            $confirmacao = $_POST['confirmacao'];
            $data_nasc = $_POST['data_nascimento'];
            $genero = $_POST['genero'];

            if ($nome === '' || $username === '' || $email === '' ||
                $senha === '' || $confirmacao === '' || $data_nasc === '' || $genero === '') {
                $errors[] = "Todos os campos são obrigatórios.";
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = "E-mail inválido.";
            } elseif ($this->userModel->findByEmail($email)) {
                $errors[] = "E-mail já cadastrado.";
            }

            if ($this->userModel->findByUsername($username)) {
                $errors[] = "Nome de usuário já existe.";
            }

            if (!preg_match('/^(?=.*[A-Z])(?=.*\d).{6,}$/', $senha)) {
                $errors[] = "A senha deve ter no mínimo 6 caracteres, 1 letra maiúscula e 1 número.";
            }

            if ($senha !== $confirmacao) {
                $errors[] = "Senha e confirmação não coincidem.";
            }

            $fotoBlob = null;
            if (!empty($_FILES['foto']['tmp_name'])) {
                $fotoBlob = file_get_contents($_FILES['foto']['tmp_name']);
            }

            if (empty($errors)) {
                $hash = password_hash($senha, PASSWORD_DEFAULT);

                $this->userModel->create([
                    'nome' => $nome,
                    'username' => $username,
                    'email' => $email,
                    'senha' => $hash,
                    'foto' => $fotoBlob,
                    'data_nascimento' => $data_nasc,
                    'genero' => $genero
                ]);

                header("Location: index.php?registrado=1");
                exit;
            }
        }

        include __DIR__ . '/../views/auth/register.php';
    }

    public function logout() {
        session_start();
        session_destroy();
        header("Location: index.php");
        exit;
    }
}