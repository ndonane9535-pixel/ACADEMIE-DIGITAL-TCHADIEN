<?php require 'lib.php';$ok=$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){chk();$n=trim($_POST['nom']??'');$e=trim($_POST['email']??'');$m=trim($_POST['msg']??'');
 if($n===''||!filter_var($e,FILTER_VALIDATE_EMAIL)||strlen($m)<5)$err='Remplissez correctement tous les champs.';
 else{envoyer(ADMIN_EMAIL,'Message du site de '.$n,"De : $n <$e>\r\n\r\n$m");$ok='Merci, votre message est envoyé. Pour une réponse plus rapide, écrivez-nous sur WhatsApp.';}}
top('Contact');echo '<div class="hero"><h2>Contactez-nous</h2><p>Une question sur une formation ou un paiement ? Nous répondons vite.</p></div>';
if($ok)echo '<div class="ok">'.h($ok).'</div>';if($err)echo '<div class="err">'.h($err).'</div>';
echo '<div class="card"><p><a class="btn" style="background:#25d366" href="'.h(wa(WA_NUM,'Bonjour, j’ai une question.')).'">Écrire sur WhatsApp</a></p><form method="post">'.tok().'<input name="nom" placeholder="Votre nom" required><input type="email" name="email" placeholder="Votre e-mail" required><textarea name="msg" rows="5" placeholder="Votre message" required style="width:100%;font:inherit;padding:10px;border:1px solid #c9d3e3;border-radius:10px"></textarea><br><button>Envoyer</button></form></div>';bottom();
