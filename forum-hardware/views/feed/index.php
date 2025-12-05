<?php include __DIR__ . '/../partials/header.php'; ?>
<?php include __DIR__ . '/../partials/navbar.php'; ?>

<div class="feed-container">

    <div class="new-post-card">
        <h2>Novo post</h2>

        <?php if (!empty($errors)): ?>
            <div class="alert error">
                <?php foreach ($errors as $e): ?>
                    <p><?= htmlspecialchars($e) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <textarea name="conteudo" placeholder="Compartilhe algo sobre hardware..." required></textarea>
            <button type="submit" name="novo_post" class="btn-primary">Publicar</button>
        </form>
    </div>

    <div class="posts-list">
        <?php foreach ($posts as $post): ?>
            <div class="post-card">

                <div class="post-header">
                    <div class="post-avatar">
                        <?php if ($post['foto']): ?>
                            <img src="data:image/jpeg;base64,<?= base64_encode($post['foto']) ?>">
                        <?php else: ?>
                            <div class="avatar-placeholder"><?= strtoupper($post['username'][0]) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="post-user-info">
                        <span class="post-username"><?= htmlspecialchars($post['username']) ?></span>
                        <span class="post-name"><?= htmlspecialchars($post['nome']) ?></span>
                    </div>
                </div>

                <div class="post-content">
                    <?= nl2br(htmlspecialchars($post['conteudo'])) ?>
                </div>

                <div class="post-actions">
                    <form method="POST">
                        <input type="hidden" name="like_post_id" value="<?= $post['post_id'] ?>">

                        <?php if ($post['curtidas'] > 0): ?>
                            <button type="submit" name="acao" value="descurtir" class="btn-like liked">♥</button>
                        <?php else: ?>
                            <button type="submit" name="acao" value="curtir" class="btn-like">♡</button>
                        <?php endif; ?>

                        <span class="like-count"><?= $post['curtidas'] ?> curtidas</span>
                    </form>
                </div>

            </div>
        <?php endforeach; ?>
    </div>

</div>

</body>
</html>