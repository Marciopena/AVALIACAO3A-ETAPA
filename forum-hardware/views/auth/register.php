<?php include __DIR__ . '/../partials/header.php'; ?>
<?php include __DIR__ . '/../partials/navbar.php'; ?>

<div class="auth-container">
    <div class="auth-card">
        <h1>Criar conta</h1>

        <?php if (!empty($errors)): ?>
            <div class="alert error">
                <?php foreach ($errors as $e): ?>
                    <p><?= htmlspecialchars($e) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" class="form">

            <label>Nome completo</label>
            <input type="text" name="nome" value="<?= htmlspecialchars($old['nome'] ?? '') ?>" required>

            <label>Nome de usuário</label>
            <input type="text" name="username" value="<?= htmlspecialchars($old['username'] ?? '') ?>" required>

            <label>E-mail</label>
            <input type="email" name="email" value="<?= htmlspecialchars($old['email'] ?? '') ?>" required>

            <label>Senha</label>
            <input type="password" name="senha" required>

            <label>Confirmação de senha</label>
            <input type="password" name="confirmacao" required>

            <label>Data de nascimento</label>
            <input type="date" name="data_nascimento" value="<?= htmlspecialchars($old['data_nascimento'] ?? '') ?>" required>

            <label>Gênero</label>
            <select name="genero" required>
                <option value="">Selecione</option>
                <option value="feminino" <?= (isset($old['genero']) && $old['genero']=='feminino')?'selected':''; ?>>Feminino</option>
                <option value="masculino" <?= (isset($old['genero']) && $old['genero']=='masculino')?'selected':''; ?>>Masculino</option>
                <option value="outro" <?= (isset($old['genero']) && $old['genero']=='outro')?'selected':''; ?>>Outro</option>
            </select>

            <label>Foto de perfil (opcional)</label>
            <input type="file" name="foto" accept="image/*">

            <button type="submit" class="btn-primary">Cadastrar</button>
        </form>

        <p class="auth-switch">
            Já tem conta? <a href="index.php">Entrar</a>
        </p>
    </div>
</div>

</body>
</html>