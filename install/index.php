<?php
declare(strict_types=1);
if (file_exists(__DIR__ . '/../includes/config.php')) { header('Location: /'); exit; }
$done='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $cfg = ['app_url'=>rtrim($_POST['app_url'],'/'),'db'=>['host'=>$_POST['db_host'],'name'=>$_POST['db_name'],'user'=>$_POST['db_user'],'pass'=>$_POST['db_pass']],'app_key'=>bin2hex(random_bytes(32)),'stripe'=>['public'=>$_POST['stripe_public'],'secret'=>$_POST['stripe_secret'],'webhook_secret'=>$_POST['stripe_webhook']],'mail_from'=>$_POST['mail_from']];
    $content = "<?php\nreturn ".var_export($cfg,true).";\n";
    file_put_contents(__DIR__.'/../includes/config.php',$content);
    $pdo = new PDO(sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4',$cfg['db']['host'],$cfg['db']['name']),$cfg['db']['user'],$cfg['db']['pass']);
    $sql=file_get_contents(__DIR__.'/schema.sql'); $pdo->exec($sql);
    $st=$pdo->prepare('INSERT INTO users(name,email,password_hash,role,email_verified_at) VALUES(?,?,?,?,NOW())');
    $st->execute([$_POST['admin_name'],$_POST['admin_email'],password_hash($_POST['admin_password'],PASSWORD_DEFAULT),'admin']);
    $done='Installation complete. <a href="/">Open OrganicTrack AI</a>';
}
?><!doctype html><html><body><h1>OrganicTrack AI Installer</h1><?=$done?><form method="post"><input name="app_url" placeholder="App URL" required><input name="db_host" placeholder="DB host" required><input name="db_name" placeholder="DB name" required><input name="db_user" placeholder="DB user" required><input name="db_pass" placeholder="DB pass"><input name="admin_name" placeholder="Admin name" required><input type="email" name="admin_email" placeholder="Admin email" required><input type="password" name="admin_password" placeholder="Admin password" required><input name="stripe_public" placeholder="Stripe public key"><input name="stripe_secret" placeholder="Stripe secret key"><input name="stripe_webhook" placeholder="Stripe webhook secret"><input name="mail_from" placeholder="Mail from" required><button>Install</button></form></body></html>
