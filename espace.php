<?php require 'lib.php';$u=need();$msg=$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){chk();$cid=(int)($_POST['course']??0);$op=$_POST['operateur']??'';$tp=trim($_POST['tel']??'');$ref=strtoupper(trim($_POST['ref']??''));
 $c=db()->prepare('SELECT * FROM courses WHERE id=? AND actif=1');$c->execute([$cid]);$c=$c->fetch();
 if(!$c||!in_array($op,['Airtel Money','Moov Money'],true)||$tp===''||strlen($ref)<4)$err='Remplissez tous les champs (référence de transaction : 4 caractères min.).';
 else{try{db()->prepare('INSERT INTO inscriptions(user_id,course_id,operateur,tel_paiement,ref_paiement,montant) VALUES(?,?,?,?,?,?)')->execute([$u['id'],$cid,$op,$tp,$ref,$c['prix']]);$msg='Paiement enregistré. Il sera vérifié par l’administration, puis votre formation sera activée.';}
  catch(PDOException $e){$err='Vous êtes déjà inscrit à cette formation, ou cette référence existe déjà.';}}}
$mine=db()->prepare('SELECT i.*,c.titre,ce.code FROM inscriptions i JOIN courses c ON c.id=i.course_id LEFT JOIN certificats ce ON ce.inscription_id=i.id WHERE i.user_id=? ORDER BY i.id DESC');$mine->execute([$u['id']]);
$taken=array_column(db()->query('SELECT course_id FROM inscriptions WHERE user_id='.(int)$u['id'])->fetchAll(),'course_id');
top('Mon espace');echo '<h2>Bonjour '.h($u['nom']).'</h2>';if($msg)echo '<div class="ok">'.h($msg).'<br><a href="'.h(wa(WA_NUM,'Bonjour, voici ma preuve de paiement. Nom : '.$u['nom'].' – Référence : '.$ref)).'">Envoyer la preuve sur WhatsApp pour aller plus vite</a></div>';if($err)echo '<div class="err">'.h($err).'</div>';?>
<div class="card"><h3>Mes formations</h3><table><tr><th>Formation</th><th>Statut</th><th>Certificat</th></tr>
<?php foreach($mine as $r){$lbl=['en_attente'=>'Paiement en vérification','actif'=>'Actif','refuse'=>'Paiement refusé','termine'=>'Terminé'][$r['statut']];
echo '<tr><td>'.h($r['titre']).'</td><td><span class="tag">'.$lbl.'</span></td><td>'.($r['code']?'<a href="certificat.php?code='.h($r['code']).'">Voir / imprimer</a>':'—').'</td></tr>';}?></table></div>
<div class="card"><h3>S’inscrire à une formation</h3>
<p>1) Envoyez le montant par <b>Airtel Money : <?=h(AIRTEL_NUM)?></b> ou <b>Moov Money : <?=h(MOOV_NUM)?></b>. 2) Saisissez ci-dessous la référence reçue par SMS.</p>
<form method="post"><?=tok()?><select name="course" required><option value="">Choisir une formation</option>
<?php foreach(db()->query('SELECT * FROM courses WHERE actif=1') as $c)if(!in_array($c['id'],$taken))echo '<option value="'.$c['id'].'">'.h($c['titre']).' – '.number_format($c['prix'],0,',',' ').' FCFA</option>';?></select>
<select name="operateur" required><option>Airtel Money</option><option>Moov Money</option></select>
<input name="tel" placeholder="Numéro utilisé pour payer" required><input name="ref" placeholder="Référence de la transaction (SMS)" required><button>Envoyer mon paiement</button></form></div>
<?php bottom();
