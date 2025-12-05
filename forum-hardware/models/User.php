<?php
class User {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function findByEmail($email) {
        $stmt = $this->pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public function findByUsername($username) {
        $stmt = $this->pdo->prepare("SELECT * FROM usuarios WHERE username = ?");
        $stmt->execute([$username]);
        return $stmt->fetch();
    }

    public function findById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($data) {
        $sql = "INSERT INTO usuarios (nome, username, email, senha, foto, data_nascimento, genero)
                VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            $data['nome'],
            $data['username'],
            $data['email'],
            $data['senha'],
            $data['foto'],
            $data['data_nascimento'],
            $data['genero']
        ]);
    }

    public function updateProfile($id, $data) {
        $sql = "UPDATE usuarios SET nome=?, username=?, data_nascimento=?, genero=?, foto=? WHERE id=?";
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            $data['nome'],
            $data['username'],
            $data['data_nascimento'],
            $data['genero'],
            $data['foto'],
            $id
        ]);
    }

    public function searchUsers($term, $currentUserId) {
        $sql = "SELECT u.*,
                (SELECT COUNT(*) FROM seguidores s 
                 WHERE s.seguidor_id = ? AND s.seguido_id = u.id) AS seguindo
                FROM usuarios u
                WHERE (u.nome LIKE ? OR u.username LIKE ?)
                AND u.id != ?
                ORDER BY u.nome";

        $stmt = $this->pdo->prepare($sql);
        $like = "%$term%";

        $stmt->execute([$currentUserId, $like, $like, $currentUserId]);

        return $stmt->fetchAll();
    }
}