<?php require 'lib.php';
if(($_GET['a']??'')==='out'){session_destroy();header('Location: compte.php');exit;}
$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){chk();$email=strtolower(trim($_POST['email']??''));$pw=$_POST['pass']??'';
 if(!filter_var($email,FILTER_VALIDATE_EMAIL))$err='E-mail invalide.';
 elseif(($_POST['mode']??'')==='reg'){$nom=trim($_POST['nom']??'');$tel=trim($_POST['tel']??'');
  if($nom===''||strlen($pw)<8)$err='Nom requis et mot de passe de 8 caractères minimum.';
  else{try{db()->prepare('INSERT INTO users(nom,email,tel,pass,role) VALUES(?,?,?,?,?)')->execute([$nom,$email,$tel,password_hash($pw,PASSWORD_DEFAULT),($email===strtolower(ADMIN_EMAIL)||!(int)db()->query('SELECT COUNT(*) FROM users')->fetchColumn())?'admin':'eleve']);}catch(PDOException $e){$err='Cet e-mail est déjà inscrit.';}
   if(!$err){$_POST['mode']='in';envoyer($email,'Bienvenue à l’Académie Digitale Tchadienne',"Bonjour $nom,\n\nVotre compte est créé. Connectez-vous pour vous inscrire à une formation.\n\nAcadémie Digitale Tchadienne");}}}
 if(!$err&&($_POST['mode']??'')==='in'){$s=db()->prepare('SELECT * FROM users WHERE email=?');$s->execute([$email]);$u=$s->fetch();
  if($u&&password_verify($pw,$u['pass'])){session_regenerate_id(true);$_SESSION['u']=['id'=>$u['id'],'nom'=>$u['nom'],'role'=>$u['role']];header('Location: espace.php');exit;}$err='E-mail ou mot de passe incorrect.';}}
top('Compte');if($err)echo '<div class="err">'.h($err).'</div>';?>
<div class="card"><h2>Connexion</h2><form method="post"><?=tok()?><input type="hidden" name="mode" value="in"><input type="email" name="email" placeholder="E-mail" required><input type="password" name="pass" placeholder="Mot de passe" required><button>Se connecter</button></form></div>
<div class="card"><h2>Créer un compte</h2><form method="post"><?=tok()?><input type="hidden" name="mode" value="reg"><input name="nom" placeholder="Nom complet" required><input type="email" name="email" placeholder="E-mail" required><input name="tel" placeholder="Téléphone (ex. 66 00 00 00)"><input type="password" name="pass" placeholder="Mot de passe (8 caractères min.)" minlength="8" required><button>Créer mon compte</button></form></div>
<?php bottom();
