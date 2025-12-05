<?php include __DIR__ . '/../partials/header.php'; ?>
<?php include __DIR__ . '/../partials/navbar.php'; ?>

<div class="search-container">
    <div class="search-card">

        <h2>Pesquisar usuários</h2>

        <form method="GET" class="form">
            <input type="text" name="q" placeholder="Nome ou username" value="<?= htmlspecialchars($term) ?>">
            <button type="submit" class="btn-primary">Pesquisar</button>
        </form>

        <div class="search-results">

            <?php if ($term !== '' && empty($resultados)): ?>
                <p>Nenhum usuário encontrado.</p>
            <?php endif; ?>

            <?php foreach ($resultados as $u): ?>
                <div class="user-row">

                    <div class="user-row-avatar">
                        <?php if ($u['foto']): ?>
                            <img src="data:image/jpeg;base64,<?= base64_encode($u['foto']) ?>">
                        <?php else: ?>
                            <div class="avatar-placeholder"><?= strtoupper($u['username'][0]) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="user-row-info">
                        <span class="user-row-username"><?= htmlspecialchars($u['username']) ?></span>
                        <span class="user-row-name"><?= htmlspecialchars($u['nome']) ?></span>
                    </div>

                    <div class="user-row-action">
                        <form method="POST" action="pesquisa.php">
                            <input type="hidden" name="user_id_follow" value="<?= $u['id'] ?>">
                            <input type="hidden" name="q" value="<?= htmlspecialchars($term) ?>">

                            <button type="submit" class="btn-secondary">
                                <?= $u['seguindo'] ? 'Deixar de seguir' : 'Seguir' ?>
                            </button>
                        </form>
                    </div>

                </div>
            <?php endforeach; ?>

        </div>

    </div>
</div>

</body>
</html>