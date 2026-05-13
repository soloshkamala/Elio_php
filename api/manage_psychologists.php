<?php
// Спрощений приклад для зміни ролі в manage_psychologists.php
if (isset($_GET['make_psychologist'])) {
    $id = (int)$_GET['make_psychologist'];
    $stmt = $pdo->prepare("UPDATE users SET role = 'psychologist' WHERE id = ?");
    $stmt->execute([$id]);
}

$users = $pdo->query("SELECT * FROM users")->fetchAll();
?>

<table>
    <?php foreach ($users as $u): ?>
    <tr>
        <td><?= $u['full_name'] ?></td>
        <td><?= $u['role'] ?></td>
        <td><a href="?make_psychologist=<?= $u['id'] ?>">Зробити психологом</a></td>
    </tr>
    <?php endforeach; ?>
</table>