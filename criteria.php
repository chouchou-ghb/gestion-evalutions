<?php
// Connexion MySQL (XAMPP : root, mot de passe vide)
try {
    $pdo = new PDO('mysql:host=localhost;dbname=dss_guelma;charset=utf8mb4', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Erreur de connexion : ' . htmlspecialchars($e->getMessage()));
}

$message = '';
$edit = null;

// Supprimer
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare('DELETE FROM criteria WHERE id = ?');
    $stmt->execute([(int)$_GET['delete']]);
    header('Location: criteria.php');
    exit;
}

// Charger un critère à modifier
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM criteria WHERE id = ?');
    $stmt->execute([(int)$_GET['edit']]);
    $edit = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Ajouter ou modifier
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id     = (int)($_POST['id'] ?? 0);
    $name   = trim($_POST['name'] ?? '');
    $type   = $_POST['type'] ?? '';
    $weight = $_POST['weight'] ?? '';

    if ($name === '' || !in_array($type, ['max', 'min'], true) || !is_numeric($weight)
        || $weight < 0 || $weight > 1) {
        $message = 'Données invalides : le poids doit être entre 0 et 1.';
    } else {
        if ($id > 0) {
            $stmt = $pdo->prepare('UPDATE criteria SET name = ?, type = ?, weight = ? WHERE id = ?');
            $stmt->execute([$name, $type, $weight, $id]);
        } else {
            $stmt = $pdo->prepare('INSERT INTO criteria (name, type, weight) VALUES (?, ?, ?)');
            $stmt->execute([$name, $type, $weight]);
        }
        header('Location: criteria.php');
        exit;
    }
}

$list = $pdo->query('SELECT * FROM criteria ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
$totalWeight = array_sum(array_column($list, 'weight'));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Critères</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; margin: 20px 0; }
        th, td { border: 1px solid #999; padding: 6px 12px; }
        th { background: #eee; }
        input, select { padding: 5px; margin: 3px 8px 3px 0; }
        .error { color: #b00; }
        .ok { color: #070; }
    </style>
</head>
<body>
    <h1>Gestion des critères</h1>

    <?php if ($message): ?>
        <p class="error"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <h2><?= $edit ? 'Modifier' : 'Ajouter' ?> un critère</h2>
    <form method="post">
        <input type="hidden" name="id" value="<?= $edit ? (int)$edit['id'] : 0 ?>">
        <input type="text" name="name" placeholder="Nom du critère" size="35"
               value="<?= $edit ? htmlspecialchars($edit['name']) : '' ?>" required>
        <select name="type">
            <option value="max" <?= ($edit && $edit['type'] === 'max') ? 'selected' : '' ?>>Maximiser</option>
            <option value="min" <?= ($edit && $edit['type'] === 'min') ? 'selected' : '' ?>>Minimiser</option>
        </select>
        <input type="number" name="weight" step="0.01" min="0" max="1" placeholder="Poids"
               value="<?= $edit ? htmlspecialchars($edit['weight']) : '' ?>" required>
        <button type="submit"><?= $edit ? 'Enregistrer' : 'Ajouter' ?></button>
        <?php if ($edit): ?><a href="criteria.php">Annuler</a><?php endif; ?>
    </form>

    <table>
        <tr><th>ID</th><th>Critère</th><th>Type</th><th>Poids</th><th>Actions</th></tr>
        <?php foreach ($list as $c): ?>
            <tr>
                <td><?= (int)$c['id'] ?></td>
                <td><?= htmlspecialchars($c['name']) ?></td>
                <td><?= $c['type'] === 'max' ? 'Maximiser' : 'Minimiser' ?></td>
                <td><?= number_format($c['weight'], 2) ?></td>
                <td>
                    <a href="?edit=<?= (int)$c['id'] ?>">Modifier</a> |
                    <a href="?delete=<?= (int)$c['id'] ?>"
                       onclick="return confirm('Supprimer ce critère ?')">Supprimer</a>
                </td>
            </tr>
        <?php endforeach; ?>
        <tr>
            <th colspan="3">Total des poids</th>
            <th colspan="2" class="<?= abs($totalWeight - 1) < 0.001 ? 'ok' : 'error' ?>">
                <?= number_format($totalWeight, 2) ?>
                <?= abs($totalWeight - 1) < 0.001 ? '✓' : '(doit être égal à 1.00)' ?>
            </th>
        </tr>
    </table>

    <p><a href="specializations.php">Spécialisations</a> | <a href="ranking.php">Classement</a></p>
</body>
</html>
