<?php
// paiement.php : paiement Airtel/Moov Money (manuel) + validation admin
// Usage élève : paiement.php?formation=Gestion%20et%20management
// Usage admin : paiement.php?admin=1
session_start();

// ====== CONFIG À MODIFIER ======
$DB = ['host' => 'localhost', 'name' => 'academie', 'user' => 'root', 'pass' => ''];
$NUMEROS = ['Airtel Money' => '+235 XX XX XX XX', 'Moov Money' => '+235 XX XX XX XX'];
$PRIX = 2000; // FCFA
$ADMIN_MDP = 'changez-moi';
// ================================

$pdo = new PDO("mysql:host={$DB['host']};dbname={$DB['name']};charset=utf8mb4", $DB['user'], $DB['pass'],
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$pdo->exec("CREATE TABLE IF NOT EXISTS paiements (
  id INT AUTO_INCREMENT PRIMARY KEY,
  formation VARCHAR(150) NOT NULL,
  nom VARCHAR(100) NOT NULL,
  telephone VARCHAR(30) NOT NULL,
  operateur VARCHAR(20) NOT NULL,
  tx_id VARCHAR(60) NOT NULL UNIQUE,
  montant INT NOT NULL,
  statut ENUM('en_attente','valide','refuse') DEFAULT 'en_attente',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) CHARACTER SET utf8mb4");

function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

// ---------- ADMIN ----------
if (isset($_GET['admin'])) {
    if (isset($_POST['mdp'])) {
        if (hash_equals($ADMIN_MDP, $_POST['mdp'])) $_SESSION['admin'] = true;
    }
    if (empty($_SESSION['admin'])) {
        echo '<meta name="viewport" content="width=device-width,initial-scale=1"><form method="post" style="max-width:320px;margin:40px auto;font-family:sans-serif">
        <h3>Admin</h3><input type="password" name="mdp" placeholder="Mot de passe" style="width:100%;padding:10px">
        <button style="margin-top:10px;padding:10px 16px">Entrer</button></form>';
        exit;
    }
    if (isset($_POST['id'], $_POST['action']) && in_array($_POST['action'], ['valide', 'refuse'], true)) {
        $pdo->prepare("UPDATE paiements SET statut=? WHERE id=?")->execute([$_POST['action'], (int)$_POST['id']]);
        // TODO : si 'valide', ouvrir l'accès de l'élève à la formation dans votre table d'inscriptions
    }
    $rows = $pdo->query("SELECT * FROM paiements ORDER BY statut='en_attente' DESC, id DESC LIMIT 200")->fetchAll(PDO::FETCH_ASSOC);
    ?>
    <!DOCTYPE html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Paiements</title>
    <style>body{font-family:sans-serif;margin:12px}.c{border:1px solid #ccd;border-radius:10px;padding:12px;margin-bottom:10px}
    button{padding:8px 12px;border:0;border-radius:6px;color:#fff;margin-right:6px}.v{background:#1a9e4b}.r{background:#c0392b}</style></head><body>
    <h2>Paiements reçus</h2>
    <?php foreach ($rows as $p): ?>
      <div class="c">
        <b><?= h($p['formation']) ?></b> · <?= h($p['montant']) ?> FCFA<br>
        <?= h($p['nom']) ?> · <?= h($p['telephone']) ?><br>
        <?= h($p['operateur']) ?> · ID : <b><?= h($p['tx_id']) ?></b><br>
        <small><?= h($p['created_at']) ?> · statut : <?= h($p['statut']) ?></small>
        <?php if ($p['statut'] === 'en_attente'): ?>
        <form method="post" style="margin-top:8px"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
          <button class="v" name="action" value="valide">Valider</button>
          <button class="r" name="action" value="refuse">Refuser</button></form>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
    </body></html>
    <?php
    exit;
}

// ---------- ÉLÈVE ----------
$formation = trim($_GET['formation'] ?? $_POST['formation'] ?? '');
$msg = ''; $ok = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $formation !== '') {
    $nom = trim($_POST['nom'] ?? '');
    $tel = preg_replace('/[^0-9+ ]/', '', $_POST['telephone'] ?? '');
    $op  = $_POST['operateur'] ?? '';
    $tx  = strtoupper(trim($_POST['tx_id'] ?? ''));
    if ($nom === '' || strlen($tel) < 8 || !isset($NUMEROS[$op]) || !preg_match('/^[A-Z0-9.\-]{6,60}$/', $tx)) {
        $msg = 'Veuillez remplir tous les champs correctement.';
    } else {
        try {
            $pdo->prepare("INSERT INTO paiements (formation,nom,telephone,operateur,tx_id,montant) VALUES (?,?,?,?,?,?)")
                ->execute([$formation, $nom, $tel, $op, $tx, $PRIX]);
            $ok = true;
            $msg = 'Merci ! Votre paiement est en cours de vérification. Vous serez activé dès validation.';
        } catch (PDOException $e) {
            $msg = ($e->getCode() == 23000) ? 'Cet ID de transaction a déjà été utilisé.' : 'Erreur, réessayez.';
        }
    }
}
?>
<!DOCTYPE html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Paiement · Académie Digitale Tchadienne</title>
<style>
body{font-family:sans-serif;background:#f2f6fc;margin:0;padding:14px}
.box{max-width:440px;margin:0 auto;background:#fff;border-radius:14px;padding:18px;box-shadow:0 2px 10px #0001}
h2{margin-top:0;color:#1d4f91}label{display:block;margin-top:12px;font-weight:600;font-size:14px}
input,select{width:100%;padding:11px;border:1px solid #bcc8da;border-radius:8px;font-size:16px;box-sizing:border-box}
button{width:100%;margin-top:16px;padding:13px;border:0;border-radius:8px;background:#2f80ed;color:#fff;font-size:16px}
.info{background:#eaf2ff;border-radius:8px;padding:10px;margin:10px 0;font-size:14px}
.msg{padding:10px;border-radius:8px;margin-bottom:10px;background:<?= $ok ? '#e3f6e9' : '#fdecea' ?>}
</style></head><body><div class="box">
<h2>Paiement de la formation</h2>
<?php if ($formation === ''): ?>
  <p>Aucune formation sélectionnée. <a href="index.html#formations">Retour aux formations</a></p>
<?php else: ?>
  <p><b><?= h($formation) ?></b><br>Montant : <b><?= number_format($PRIX, 0, ',', ' ') ?> FCFA</b></p>
  <?php if ($msg): ?><div class="msg"><?= h($msg) ?></div><?php endif; ?>
  <?php if (!$ok): ?>
  <div class="info"><b>Étapes :</b><br>1. Envoyez <?= number_format($PRIX, 0, ',', ' ') ?> FCFA à :<br>
    <?php foreach ($NUMEROS as $o => $n): ?>• <?= h($o) ?> : <b><?= h($n) ?></b><br><?php endforeach; ?>
    2. Notez l'ID de transaction reçu par SMS.<br>3. Remplissez le formulaire ci-dessous.</div>
  <form method="post">
    <input type="hidden" name="formation" value="<?= h($formation) ?>">
    <label>Nom complet</label><input name="nom" required value="<?= h($_POST['nom'] ?? '') ?>">
    <label>Numéro utilisé pour payer</label><input name="telephone" type="tel" required value="<?= h($_POST['telephone'] ?? '') ?>">
    <label>Opérateur</label>
    <select name="operateur"><?php foreach ($NUMEROS as $o => $n): ?><option><?= h($o) ?></option><?php endforeach; ?></select>
    <label>ID de transaction</label><input name="tx_id" required>
    <button>J'ai payé, envoyer</button>
  </form>
  <?php endif; ?>
<?php endif; ?>
</div></body></html>
