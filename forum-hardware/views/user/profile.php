<?php include __DIR__ . '/../partials/header.php'; ?>
<?php include __DIR__ . '/../partials/navbar.php'; ?>

<div class="profile-container">
    <div class="profile-card">

        <h2>Meu perfil</h2>

        <?php if (!empty($errors)): ?>
            <div class="alert error">
                <?php foreach ($errors as $e): ?>
                    <p><?= htmlspecialchars($e) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="alert success">Perfil atualizado com sucesso!</div>
        <?php endif; ?>

        <div class="profile-header">
            <div class="profile-avatar">
                <?php if ($user['foto']): ?>
                    <img src="data:image/jpeg;base64,<?= base64_encode($user['foto']) ?>">
                <?php else: ?>
                    <div class="avatar-placeholder"><?= strtoupper($user['username'][0]) ?></div>
                <?php endif; ?>
            </div>

            <div class="profile-info">
                <h3><?= htmlspecialchars($user['username']) ?></h3>
                <p><?= htmlspecialchars($user['nome']) ?></p>
            </div>
        </div>

        <form method="POST" enctype="multipart/form-data" class="form">

            <label>Nome completo</label>
            <input type="text" name="nome" value="<?= htmlspecialchars($user['nome']) ?>" required>

            <label>Nome de usuário</label>
            <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" required>

            <label>Data de nascimento</label>
            <input type="date" name="data_nascimento" value="<?= htmlspecialchars($user['data_nascimento']) ?>" required>

            <label>Gênero</label>
            <select name="genero" required>
                <option value="feminino" <?= $user['genero']=='feminino'?'selected':''; ?>>Feminino</option>
                <option value="masculino" <?= $user['genero']=='masculino'?'selected':''; ?>>Masculino</option>
                <option value="outro" <?= $user['genero']=='outro'?'selected':''; ?>>Outro</option>
            </select>

            <label>Foto de perfil</label>
            <input type="file" name="foto" accept="image/*">

            <button type="submit" class="btn-primary">Salvar</button>
        </form>

    </div>
</div>

</body>
</html>