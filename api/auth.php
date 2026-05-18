<?php
declare(strict_types=1);
require_once __DIR__.'/../includes/funcoes.php'; check_csrf();
$action=$_GET['action']??'login';
if($action==='cadastro'){
  $nome=trim($_POST['nome']??'');$email=trim($_POST['email']??'');$senha=$_POST['senha']??'';$senha2=$_POST['senha2']??'';
  if(!$nome||!filter_var($email,FILTER_VALIDATE_EMAIL)||$senha!==$senha2||!password_ok($senha)) die('Dados inválidos');
  $st=$pdo->prepare('SELECT id FROM usuarios WHERE email=?');$st->execute([$email]); if($st->fetch()) die('E-mail já existe');
  $token=random_token(24);$hash=password_hash($senha,PASSWORD_BCRYPT,['cost'=>12]);
  $pdo->prepare('INSERT INTO usuarios (nome,email,senha,tipo,trial_dias,trial_inicio,trial_fim,token_confirmacao,email_confirmado,ip_cadastro) VALUES (?,?,?,\'usuario_trial\',7,NOW(),DATE_ADD(NOW(),INTERVAL 7 DAY),?,0,?)')->execute([$nome,$email,$hash,$token,client_ip()]);
  header('Location:/login.php?ok=cadastro'); exit;
}
$email=trim($_POST['email']??'');$senha=$_POST['senha']??'';
$st=$pdo->prepare('SELECT * FROM usuarios WHERE email=? LIMIT 1');$st->execute([$email]);$u=$st->fetch();
if(!$u||!password_verify($senha,$u['senha'])) die('Credenciais inválidas');
$tok=random_token(32);$_SESSION['session_token']=$tok;session_regenerate_id(true);
$pdo->prepare('INSERT INTO sessoes (usuario_id,token,ip,user_agent,expira_em) VALUES (?,?,?,?,DATE_ADD(NOW(),INTERVAL 24 HOUR))')->execute([$u['id'],$tok,client_ip(),$_SERVER['HTTP_USER_AGENT']??'']);
header('Location:'.($u['tipo']==='admin_master'?'/admin/index.php':'/dashboard.php'));
