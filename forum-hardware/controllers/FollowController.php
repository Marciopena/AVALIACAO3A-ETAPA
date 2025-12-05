<?php
require_once __DIR__ . '/../models/Follow.php';

class FollowController {
    private $pdo;
    private $followModel;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->followModel = new Follow($pdo);
    }

    public function toggle() {
        session_start();

        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php");
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $seguido = $_POST['user_id_follow'];
            $seguidor = $_SESSION['user_id'];

            if ($this->followModel->isFollowing($seguidor, $seguido)) {
                $this->followModel->unfollow($seguidor, $seguido);
            } else {
                $this->followModel->follow($seguidor, $seguido);
            }
        }

        header("Location: pesquisa.php?q=" . urlencode($_POST['q']));
        exit;
    }
}