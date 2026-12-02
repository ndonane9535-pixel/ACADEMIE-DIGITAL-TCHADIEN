<?php
// Réglages : copiez config.exemple.php en config.php et modifiez-le (sur XAMPP, les valeurs par défaut ci-dessous suffisent).
if(is_file(__DIR__.'/config.php'))require __DIR__.'/config.php';
foreach(['DB_HOST'=>'localhost','DB_NAME'=>'academie','DB_USER'=>'root','DB_PASS'=>'','ADMIN_EMAIL'=>'admin@exemple.td','AIRTEL_NUM'=>'+235 63 65 64 65','MOOV_NUM'=>'+235 98 04 37 88','MAIL_FROM'=>'no-reply@exemple.td','WA_NUM'=>'23563656465'] as $k=>$v)if(!defined($k))define($k,$v);
session_set_cookie_params(['httponly'=>true,'samesite'=>'Lax','secure'=>!empty($_SERVER['HTTPS'])]);
session_start();
function envoyer($to,$sub,$msg){@mail($to,'=?UTF-8?B?'.base64_encode($sub).'?=',$msg,"From: Academie Digitale Tchadienne <".MAIL_FROM.">\r\nContent-Type: text/plain; charset=UTF-8");}
function db(){static $p;if(!$p)$p=new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4',DB_USER,DB_PASS,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);return $p;}
function h($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
function me(){return $_SESSION['u']??null;}
function need($admin=false){$u=me();if(!$u){header('Location: compte.php');exit;}if($admin&&$u['role']!=='admin'){http_response_code(403);exit('Accès refusé');}return $u;}
function csrf(){return $_SESSION['t']??($_SESSION['t']=bin2hex(random_bytes(16)));}
function chk(){if(!hash_equals(csrf(),$_POST['t']??'')){http_response_code(400);exit('Session expirée, rechargez la page.');}}
function tok(){return '<input type="hidden" name="t" value="'.csrf().'">';}
function top($t){$u=me();echo '<!DOCTYPE html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.h($t).' – Académie Digitale Tchadienne</title><style>
*{box-sizing:border-box}body{margin:0;font:16px/1.6 system-ui,sans-serif;background:#f5f7fb;color:#17243b}a{color:#245fc5}
header{background:linear-gradient(135deg,#0a2350,#245fc5);box-shadow:0 2px 10px rgba(0,0,0,.2);position:sticky;top:0;z-index:5;color:#fff;padding:14px 20px;display:flex;flex-wrap:wrap;gap:10px 18px;align-items:center;justify-content:space-between}header a{color:#fff;text-decoration:none;font-weight:600}
main{max-width:900px;margin:24px auto;padding:0 16px}.card{background:#fff;border:1px solid #e0e6ef;border-radius:14px;padding:18px;margin-bottom:16px;overflow-x:auto}
input,select,button{font:inherit;padding:10px 12px;border:1px solid #c9d3e3;border-radius:10px;width:100%;margin:4px 0 10px}button,.btn{background:#245fc5;color:#fff;border:0;font-weight:700;cursor:pointer;width:auto;display:inline-block;text-decoration:none;padding:10px 16px;border-radius:10px}
.ok{background:#e7f7ec;border-left:4px solid #2a9d55;padding:10px 14px;border-radius:8px;margin-bottom:14px}.err{background:#fdecec;border-left:4px solid #d33;padding:10px 14px;border-radius:8px;margin-bottom:14px}
table{border-collapse:collapse;width:100%;font-size:14px}td,th{padding:8px;border-bottom:1px solid #e0e6ef;text-align:left}.hero{background:linear-gradient(135deg,#0a2350,#245fc5);color:#fff;border-radius:16px;padding:28px 20px;margin-bottom:18px;text-align:center}.hero h2{margin:0 0 6px}.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:14px}.price{font-size:22px;font-weight:800;color:#245fc5}.tag{font-size:12px;padding:2px 8px;border-radius:99px;background:#eaf0f8}
@media print{header,.noprint{display:none}body{background:#fff}}</style></head><body><header><a href="index.html">🎓 Académie Digitale Tchadienne</a><nav><a href="index.html">Accueil</a> &nbsp; <a href="formations.php">Formations</a> &nbsp; <a href="contact.php">Contact</a> &nbsp; ';
 if($u)echo '<a href="espace.php">Mon espace</a> &nbsp; '.($u['role']==='admin'?'<a href="admin.php">Admin</a> &nbsp; ':'').'<a href="compte.php?a=out">Déconnexion</a>';else echo '<a href="compte.php">Connexion</a>';
 echo '</nav></header><main>';}
function wa($t,$m=''){$d=preg_replace('/\D/','',$t);return 'https://wa.me/'.(strlen($d)==8?'235':'').$d.($m?'?text='.rawurlencode($m):'');}
function bottom(){echo '</main><footer style="text-align:center;padding:20px;color:#5b6b85;font-size:14px">© '.date('Y').' Académie Digitale Tchadienne · <a href="index.html">Accueil</a> · <a href="'.h(wa(WA_NUM,'Bonjour, j’ai une question sur l’Académie Digitale Tchadienne.')).'">Nous contacter</a></footer><a class="noprint" href="'.h(wa(WA_NUM,'Bonjour, j’ai besoin d’aide.')).'" target="_blank" rel="noopener" style="position:fixed;right:16px;bottom:16px;background:#25d366;color:#fff;padding:12px 18px;border-radius:99px;font-weight:700;text-decoration:none;box-shadow:0 4px 14px rgba(0,0,0,.3)">WhatsApp</a></body></html>';}
