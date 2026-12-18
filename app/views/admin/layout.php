<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?= htmlspecialchars($titre ?? 'Backoffice') ?></title>
    <link rel="stylesheet" type="text/css" href="/assets/css/bootstrap.min.css">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark px-3">
        <a class="navbar-brand" href="/admin/produits">Backoffice</a>
        <div>
            <a class="text-white mr-3" href="/admin/produits">Produits</a>
            <a class="text-white mr-3" href="/admin/categories">Catégories</a>
            <a class="text-white" href="/">Voir la boutique</a>
        </div>
    </nav>

    <div class="container my-4">
        <?= $contenu ?>
    </div>

    <script src="/assets/js/jquery-2.1.0.min.js"></script>
    <script src="/assets/js/popper.js"></script>
    <script src="/assets/js/bootstrap.min.js"></script>
</body>
</html>
