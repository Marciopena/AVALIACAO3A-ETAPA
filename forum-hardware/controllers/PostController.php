<?php
require_once __DIR__ . '/../models/Post.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Comentario.php';

class PostController {
    private $pdo;
    private $postModel;
    private $userModel;
    private $comentarioModel;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->postModel = new Post($pdo);
        $this->userModel = new User($pdo);
        $this->comentarioModel = new Comentario($pdo);
    }

    public function feed() {
        session_start();

        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php");
            exit;
        }

        $user = $this->userModel->findById($_SESSION['user_id']);
        $errors = [];

        // Criar novo post
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['novo_post'])) {
            $conteudo = trim($_POST['conteudo']);
            $imagemBlob = null;

            if (!empty($_FILES['imagem']['tmp_name'])) {
                $imagemBlob = file_get_contents($_FILES['imagem']['tmp_name']);
            }

            if ($conteudo === '' && !$imagemBlob) {
                $errors[] = "O post não pode estar vazio.";
            } else {
                $this->postModel->create($_SESSION['user_id'], $conteudo, $imagemBlob);
                header("Location: feed.php");
                exit;
            }
        }

        // Curtir / descurtir
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['like_post_id'])) {
            $postId = $_POST['like_post_id'];

            if ($_POST['acao'] === 'curtir') {
                $this->postModel->like($postId);
            } else {
                $this->postModel->unlike($postId);
            }

            header("Location: feed.php");
            exit;
        }

        // Comentários
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comentario_post_id'])) {
            $this->comentarioModel->add(
                $_POST['comentario_post_id'],
                $_SESSION['user_id'],
                trim($_POST['comentario'])
            );
            header("Location: feed.php");
            exit;
        }

        $posts = $this->postModel->getFeed($_SESSION['user_id']);

        include __DIR__ . '/../views/feed/index.php';
    }
}