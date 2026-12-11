<?php
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Carnet — ToDo List MVC PHP</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
    <header class="brand-bar">
        <h1 class="brand">Mon <span>carnet</span></h1>
        <p class="brand-sub">Liste de tâches · PHP MVC · ISSAT Sousse</p>
    </header>

    <main class="container">
        <?php if (!empty($flash)): ?>
            <div class="flash flash-<?= htmlspecialchars($flash['type'], ENT_QUOTES, 'UTF-8') ?>" role="alert">
                <?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <?= $content /* HTML déjà échappé dans la vue */ ?>
    </main>


    <script src="public/js/app.js"></script>
</body>
</html>
