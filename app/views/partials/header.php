    <!-- ***** Header Area Start ***** -->
    <header class="header-area header-sticky">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <nav class="main-nav">
                        <!-- ***** Logo Start ***** -->
                        <a href="/" class="logo">
                            <img src="/assets/images/logo.png">
                        </a>
                        <!-- ***** Logo End ***** -->
                        <!-- ***** Menu Start ***** -->
                        <ul class="nav">
                            <li><a href="/" class="active">Accueil</a></li>
                            <?php foreach (($categories ?? []) as $c): ?>
                            <li><a href="/categorie/<?= (int) $c['id'] ?>"><?= htmlspecialchars($c['nom']) ?></a></li>
                            <?php endforeach; ?>
                            <li><a href="/#explore">Explore</a></li>
                            <li><a href="/admin/produits">Admin</a></li>
                        </ul>
                        <a class='menu-trigger'>
                            <span>Menu</span>
                        </a>
                        <!-- ***** Menu End ***** -->
                    </nav>
                </div>
            </div>
        </div>
    </header>
    <!-- ***** Header Area End ***** -->
