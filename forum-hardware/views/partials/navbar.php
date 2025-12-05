<nav class="navbar">
    <div class="nav-logo">Fórum do Hardware</div>

    <?php if (isset($_SESSION['user_id'])): ?>
        <div class="nav-links">
            <a href="feed.php">Feed</a>
            <a href="pesquisa.php">Pesquisar</a>
            <a href="perfil.php">Perfil</a>
            <a href="logout.php">Sair</a>
        </div>
    <?php endif; ?>
</nav>