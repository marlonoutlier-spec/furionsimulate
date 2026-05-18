<?php
if(file_exists(dirname(__DIR__).'/config.php')) die('Já instalado');
if($_SERVER['REQUEST_METHOD']==='POST'){
$cfg="<?php\ndefine('DB_HOST','".$_POST['db_host']."');\ndefine('DB_NAME','".$_POST['db_name']."');\ndefine('DB_USER','".$_POST['db_user']."');\ndefine('DB_PASS','".$_POST['db_pass']."');\ndefine('APP_URL','".$_POST['app_url']."');\ndefine('SMTP_HOST','".$_POST['smtp_host']."');\ndefine('SMTP_PORT',".(int)$_POST['smtp_port'].");\ndefine('SMTP_USER','".$_POST['smtp_user']."');\ndefine('SMTP_PASS','".$_POST['smtp_pass']."');\ndefine('SMTP_FROM','noreply@".parse_url($_POST['app_url'],PHP_URL_HOST)."');\ndefine('SMTP_FROM_NAME','OrgânicTrack AI');\n";
file_put_contents(dirname(__DIR__).'/config.php',$cfg);
require_once dirname(__DIR__).'/includes/db.php';
$sql=file_get_contents(__DIR__.'/schema.sql');$pdo->exec($sql);
$hash=password_hash('admin2401',PASSWORD_BCRYPT,['cost'=>12]);
$pdo->prepare("INSERT INTO usuarios (nome,email,senha,tipo,status,email_confirmado) VALUES ('Admin Master','marlonoutlier@gmail.com',?,'admin_master','ativo',1)")->execute([$hash]);
echo 'Instalado. Remova /install.'; exit; }
?><form method='post'><input name='db_host' placeholder='DB host'><input name='db_name'><input name='db_user'><input name='db_pass'><input name='app_url'><input name='smtp_host'><input name='smtp_port' value='587'><input name='smtp_user'><input name='smtp_pass'><button>Instalar</button></form>
