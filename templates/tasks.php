<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste de tâches</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .card { border: 1px solid #ddd; padding: 20px; border-radius: 8px; max-width: 600px; }
        .task { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #eee; }
        .task:last-child { border-bottom: none; }
        .done { color: #777; text-decoration: line-through; }
        button { background: #2d71d2; color: white; border: none; padding: 8px 12px; border-radius: 4px; cursor: pointer; }
        input[type="text"] { width: 100%; padding: 8px; margin-bottom: 12px; }
    </style>
</head>
<body>
<div class="card">
    <h1>Liste de tâches</h1>

    <form action="/add" method="post">
        <input type="text" name="title" placeholder="Nouvelle tâche" required>
        <button type="submit">Ajouter</button>
    </form>

    <?php if (empty($tasks)): ?>
        <p>Aucune tâche pour le moment. Ajoutez-en une !</p>
    <?php else: ?>
        <?php foreach ($tasks as $task): ?>
            <div class="task">
                <span class="<?php echo $task->isDone() ? 'done' : ''; ?>"><?php echo htmlspecialchars($task->getTitle(), ENT_QUOTES, 'UTF-8'); ?></span>
                <form action="/delete" method="post" style="margin:0;">
                    <input type="hidden" name="id" value="<?php echo $task->getId(); ?>">
                    <button type="submit">Supprimer</button>
                </form>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
</body>
</html>
