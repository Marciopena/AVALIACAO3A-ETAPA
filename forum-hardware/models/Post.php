<?php
class Post {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function create($userId, $conteudo, $imagem = null) {
        $sql = "INSERT INTO posts (usuario_id, conteudo, imagem) VALUES (?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$userId, $conteudo, $imagem]);
    }

    public function getFeed($userId) {
        $sql = "SELECT 
                    p.id AS post_id,
                    p.conteudo,
                    p.curtidas,
                    p.imagem,
                    p.data_criacao,
                    u.id AS usuario_id,
                    u.nome,
                    u.username,
                    u.foto
                FROM posts p
                INNER JOIN usuarios u ON p.usuario_id = u.id
                WHERE p.usuario_id IN (
                    SELECT seguido_id FROM seguidores WHERE seguidor_id = ?
                    UNION
                    SELECT ?
                )
                ORDER BY p.data_criacao DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$userId, $userId]);
        return $stmt->fetchAll();
    }

    public function like($postId) {
        $sql = "UPDATE posts SET curtidas = curtidas + 1 WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$postId]);
    }

    public function unlike($postId) {
        $sql = "UPDATE posts SET curtidas = GREATEST(curtidas - 1, 0) WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$postId]);
    }
}