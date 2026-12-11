<?php
$e = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');

$filterLabels = ['all' => 'Toutes', 'active' => 'En cours', 'done' => 'Terminées'];
$filterQuery  = $filter !== 'all' ? '?filter=' . $e($filter) : '';
?>

<div class="board">

    <aside class="side">

        <?php if ($editTask !== null): ?>
            <section class="panel">
                <h2 class="panel-title">Modifier la tâche</h2>
                <form method="post" action="index.php?action=update" class="task-form" data-validate>
                    <input type="hidden" name="csrf_token" value="<?= $e($csrfToken) ?>">
                    <input type="hidden" name="id" value="<?= (int) $editTask['id'] ?>">
                    <input type="hidden" name="filter" value="<?= $e($filter) ?>">
                    <input type="text" name="title" value="<?= $e($editTask['title']) ?>"
                           maxlength="255" required autofocus aria-label="Titre de la tâche">
                    <div class="form-row">
                        <button type="submit" class="btn">Enregistrer</button>
                        <a href="index.php<?= $filterQuery ?>" class="btn btn-ghost">Annuler</a>
                    </div>
                </form>
            </section>
        <?php else: ?>
            <section class="panel">
                <h2 class="panel-title">Nouvelle tâche</h2>
                <form method="post" action="index.php?action=add" class="task-form" data-validate>
                    <input type="hidden" name="csrf_token" value="<?= $e($csrfToken) ?>">
                    <input type="hidden" name="filter" value="<?= $e($filter) ?>">
                    <input type="text" name="title" placeholder="Que faut-il faire ?"
                           maxlength="255" required aria-label="Titre de la tâche">
                    <button type="submit" class="btn">Ajouter au carnet</button>
                </form>
            </section>
        <?php endif; ?>

        <nav class="panel filters" aria-label="Filtres">
            <?php foreach ($filterLabels as $key => $label): ?>
                <a href="index.php<?= $key !== 'all' ? '?filter=' . $e($key) : '' ?>"
                   class="filter<?= $filter === $key ? ' active' : '' ?>">
                    <span><?= $e($label) ?></span>
                    <span class="badge"><?= (int) ($counts[$key] ?? 0) ?></span>
                </a>
            <?php endforeach; ?>
        </nav>
    </aside>

    <section class="panel list-panel">
        <?php if (empty($tasks)): ?>
            <p class="empty">Aucune tâche à afficher pour le moment.</p>
        <?php else: ?>
            <ul class="task-list">
                <?php foreach ($tasks as $index => $task): ?>
                    <?php
                        $classes = 'task';
                        if ($task['done'])                                              { $classes .= ' done'; }
                        if ($highlightId !== null && (int) $task['id'] === $highlightId) { $classes .= ' task-new'; }
                        if ($editTask !== null && (int) $task['id'] === (int) $editTask['id']) { $classes .= ' editing'; }
                    ?>
                    <li class="<?= $classes ?>" style="--i: <?= (int) $index ?>">

                        <form method="post" action="index.php?action=toggle" class="check-form">
                            <input type="hidden" name="csrf_token" value="<?= $e($csrfToken) ?>">
                            <input type="hidden" name="id" value="<?= (int) $task['id'] ?>">
                            <input type="hidden" name="filter" value="<?= $e($filter) ?>">
                            <button type="submit" class="check"
                                    aria-label="<?= $task['done'] ? 'Rouvrir la tâche' : 'Terminer la tâche' ?>"
                                    title="<?= $task['done'] ? 'Rouvrir' : 'Terminer' ?>">✓</button>
                        </form>

                        <div class="task-body">
                            <span class="task-title"><?= $e($task['title']) ?></span>
                            <time class="task-date"><?= $e(date('d/m/Y H:i', strtotime($task['created_at']))) ?></time>
                        </div>

                        <div class="task-actions">
                            <a class="link"
                               href="index.php?action=edit&amp;id=<?= (int) $task['id'] ?><?= $filter !== 'all' ? '&amp;filter=' . $e($filter) : '' ?>">Modifier</a>
                            <form method="post" action="index.php?action=delete" class="js-delete-form">
                                <input type="hidden" name="csrf_token" value="<?= $e($csrfToken) ?>">
                                <input type="hidden" name="id" value="<?= (int) $task['id'] ?>">
                                <input type="hidden" name="filter" value="<?= $e($filter) ?>">
                                <button type="submit" class="link link-danger">Supprimer</button>
                            </form>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>

</div>
