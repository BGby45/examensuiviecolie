<?php
$fichier = 'colis.json';
if (!file_exists($fichier)) file_put_contents($fichier, json_encode([]));
$colis = json_decode(file_get_contents($fichier), true);

// Ajout d'un colis
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajouter'])) {
    $nouveau = [
        'numero' => $_POST['numero'],
        'client' => $_POST['client'],
        'tel' => $_POST['tel'],
        'description' => $_POST['description'],
        'statut' => $_POST['statut']
    ];
    $colis[] = $nouveau;
    file_put_contents($fichier, json_encode($colis));
    header('Location: index.php');
    exit;
}

// Recherche
$recherche = $_GET['recherche'] ?? '';
$filtres = array_filter($colis, function($c) use ($recherche) {
    return $recherche === '' || stripos($c['numero'], $recherche) !== false || stripos($c['tel'], $recherche) !== false;
});
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Suivi Colis</title>
</head>
<body>
    <h1>📦 Suivi des colis</h1>
    
    <!-- Formulaire ajout -->
    <h2>Ajouter un colis</h2>
    <form method="POST">
        <input type="text" name="numero" placeholder="Numéro suivi" required>
        <input type="text" name="client" placeholder="Nom client" required>
        <input type="text" name="tel" placeholder="Téléphone" required>
        <input type="text" name="description" placeholder="Description">
        <select name="statut">
            <option>En attente</option>
            <option>En cours</option>
            <option>Livré</option>
        </select>
        <button type="submit" name="ajouter">Ajouter</button>
    </form>
    
    <hr>
    
    <!-- Recherche -->
    <h2>Rechercher</h2>
    <form method="GET">
        <input type="text" name="recherche" placeholder="Numéro ou téléphone" value="<?= $recherche ?>">
        <button type="submit">Rechercher</button>
        <a href="index.php">Réinitialiser</a>
    </form>
    
    <!-- Liste des colis -->
    <h2>Liste des colis (<?= count($filtres) ?>)</h2>
    <table border="1" cellpadding="10">
        <tr>
            <th>Numéro</th><th>Client</th><th>Téléphone</th><th>Description</th><th>Statut</th>
        </tr>
        <?php if (empty($filtres)): ?>
            <tr><td colspan="5">Aucun colis trouvé</td></tr>
        <?php else: ?>
            <?php foreach ($filtres as $c): ?>
                <tr>
                    <td><?= htmlspecialchars($c['numero']) ?></td>
                    <td><?= htmlspecialchars($c['client']) ?></td>
                    <td><?= htmlspecialchars($c['tel']) ?></td>
                    <td><?= htmlspecialchars($c['description']) ?></td>
                    <td><?= $c['statut'] ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </table>
</body>
</html>