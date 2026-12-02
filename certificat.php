<?php require 'lib.php';$code=strtoupper(trim($_GET['code']??''));
$s=db()->prepare('SELECT ce.*,u.nom,c.titre FROM certificats ce JOIN inscriptions i ON i.id=ce.inscription_id JOIN users u ON u.id=i.user_id JOIN courses c ON c.id=i.course_id WHERE ce.code=?');$s->execute([$code]);$c=$s->fetch();
top('Certificat');if(!$c){echo '<div class="card"><h2>Vérifier un certificat</h2><form method="get"><input name="code" placeholder="Code (ex. ADT-1A2B3C4D5E)" value="'.h($code).'"><button>Vérifier</button></form>'.($code?'<div class="err">Aucun certificat avec ce code.</div>':'').'</div>';bottom();exit;}?>
<div class="card" style="text-align:center;border:6px double #f2b93b;padding:40px 20px;background:#fff">
<div style="font-size:42px">🎓</div><h3 style="letter-spacing:3px;color:#0a2350">ACADÉMIE DIGITALE TCHADIENNE</h3><h1 style="margin:20px 0">Certificat de réussite</h1>
<p>Décerné à</p><h2 style="color:#245fc5;font-size:30px;margin:6px 0"><?=h($c['nom'])?></h2><p>pour avoir terminé la formation</p><h2><?=h($c['titre'])?></h2>
<p>Délivré le <?=h(date('d/m/Y',strtotime($c['delivre'])))?><br><small>Code de vérification : <b><?=h($c['code'])?></b> — vérifiable sur certificat.php</small></p></div>
<p class="noprint"><button onclick="print()">Imprimer / enregistrer en PDF</button></p><?php bottom();
