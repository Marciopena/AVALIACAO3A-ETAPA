<?php
class Follow {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function isFollowing($seguidor, $seguido) {
        $sql = "SELECT id FROM seguidores WHERE seguidor_id = ? AND seguido_id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$seguidor, $seguido]);
        return $stmt->fetch();
    }

    public function follow($seguidor, $seguido) {
        $sql = "INSERT INTO seguidores (seguidor_id, seguido_id) VALUES (?, ?)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$seguidor, $seguido]);
    }

    public function unfollow($seguidor, $seguido) {
        $sql = "DELETE FROM seguidores WHERE seguidor_id = ? AND seguido_id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$seguidor, $seguido]);
    }
}