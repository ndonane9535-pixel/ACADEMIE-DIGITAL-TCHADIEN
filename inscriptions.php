<?php
// À placer dans C:\xampp\htdocs\academie\inscriptions.php
// Test : http://localhost/academie/inscriptions.php
ini_set('display_errors', 1);
error_reporting(E_ALL);

try {
    $pdo = new PDO('mysql:host=localhost;dbname=academie;charset=utf8mb4', 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    // Les colonnes de "courses" n'étant pas connues, on cherche la colonne du titre
    $colsCourses = $pdo->query('SHOW COLUMNS FROM courses')->fetchAll(PDO::FETCH_COLUMN);
    $colTitre = null;
    foreach (['titre', 'title', 'nom', 'intitule', 'libelle', 'name'] as $c) {
        if (in_array($c, $colsCourses, true)) { $colTitre = $c; break; }
    }
    if ($colTitre === null) {
        $autres = array_values(array_diff($colsCourses, ['id']));
        $colTitre = $autres[0] ?? 'id';
    }

    $sql = "SELECT i.id, u.nom AS etudiant, u.tel AS tel_etudiant,
                   c.`$colTitre` AS cours, i.statut, i.operateur,
                   i.tel_paiement, i.ref_paiement, i.montant, i.created
            FROM inscriptions i
            LEFT JOIN users u   ON u.id = i.user_id
            LEFT JOIN courses c ON c.id = i.course_id
            ORDER BY i.created DESC";
    $lignes = $pdo->query($sql)->fetchAll();
} catch (PDOException $e) {
    die('Erreur : ' . htmlspecialchars($e->getMessage()));
}

$total = 0;
$totalActifs = 0;
foreach ($lignes as $l) {
    $total += (int)$l['montant'];
    if (in_array($l['statut'], ['actif', 'termine'], true)) {
        $totalActifs += (int)$l['montant'];
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inscriptions</title>
    <style>
        body { font-family: system-ui, sans-serif; margin: 2rem; background: #f6f7f9; color: #222; }
        .cartes { display: flex; gap: 1rem; flex-wrap: wrap; margin: 1rem 0; }
        .carte { background: #fff; border: 1px solid #d5d9e0; border-radius: 8px; padding: .75rem 1.25rem; }
        .carte b { display: block; font-size: 1.4rem; }
        .wrap { overflow-x: auto; }
        table { border-collapse: collapse; width: 100%; background: #fff; }
        th, td { border: 1px solid #d5d9e0; padding: .5rem .75rem; text-align: left; white-space: nowrap; }
        th { background: #2563eb; color: #fff; }
        .badge { padding: .15rem .6rem; border-radius: 999px; font-size: .85rem; font-weight: 600; }
        .en_attente { background: #fef3c7; color: #92400e; }
        .actif      { background: #d1fae5; color: #065f46; }
        .refuse     { background: #fee2e2; color: #991b1b; }
        .termine    { background: #dbeafe; color: #1e40af; }
    </style>
</head>
<body>
    <h1>Inscriptions</h1>

    <div class="cartes">
        <div class="carte">Inscriptions<b><?= count($lignes) ?></b></div>
        <div class="carte">Total des montants<b><?= number_format($total, 0, ',', ' ') ?></b></div>
        <div class="carte">Total actifs + terminés<b><?= number_format($totalActifs, 0, ',', ' ') ?></b></div>
    </div>

    <?php if (empty($lignes)): ?>
        <p>Aucune inscription pour le moment.</p>
    <?php else: ?>
    <div class="wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th><th>Étudiant</th><th>Cours</th><th>Statut</th><th>Opérateur</th>
                    <th>Tél. paiement</th><th>Réf. paiement</th><th>Montant</th><th>Date</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($lignes as $l): ?>
                <tr>
                    <td><?= (int)$l['id'] ?></td>
                    <td><?= htmlspecialchars((string)$l['etudiant']) ?></td>
                    <td><?= htmlspecialchars((string)$l['cours']) ?></td>
                    <td><span class="badge <?= htmlspecialchars((string)$l['statut']) ?>"><?= htmlspecialchars(str_replace('_', ' ', (string)$l['statut'])) ?></span></td>
                    <td><?= htmlspecialchars((string)$l['operateur']) ?></td>
                    <td><?= htmlspecialchars((string)$l['tel_paiement']) ?></td>
                    <td><?= htmlspecialchars((string)$l['ref_paiement']) ?></td>
                    <td><?= number_format((int)$l['montant'], 0, ',', ' ') ?></td>
                    <td><?= htmlspecialchars((string)$l['created']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</body>
</html>
