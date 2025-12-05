<?php include __DIR__ . '/../partials/header.php'; ?>
<?php include __DIR__ . '/../partials/navbar.php'; ?>

<div class="auth-container">
    <div class="auth-card">
        <h1>Entrar</h1>

        <?php if (isset($_GET['registrado'])): ?>
            <div class="alert success">Cadastro realizado com sucesso!</div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="alert error">
                <?php foreach ($errors as $e): ?>
                    <p><?= htmlspecialchars($e) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="form">
            <label>E-mail</label>
            <input type="email" name="email" value="<?= htmlspecialchars($old['email'] ?? '') ?>" required>

            <label>Senha</label>
            <input type="password" name="senha" required>

            <button type="submit" class="btn-primary">Entrar</button>
        </form>

        <p class="auth-switch">
            Não tem conta? <a href="cadastro.php">Cadastre-se</a>
        </p>
    </div>
</div>

</body>
</html>