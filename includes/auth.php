<?php
declare(strict_types=1);
require_once __DIR__.'/funcoes.php';
function require_login(bool $admin=false): array {
    global $pdo;
    if (empty($_SESSION['session_token'])) { header('Location: /login.php?erro=login'); exit; }
    $st=$pdo->prepare('SELECT s.*,u.* FROM sessoes s JOIN usuarios u ON u.id=s.usuario_id WHERE s.token=? LIMIT 1');
    $st->execute([$_SESSION['session_token']]);
    $u=$st->fetch();
    if(!$u || strtotime($u['expira_em'])<time() || $u['ip']!==client_ip()) { session_destroy(); header('Location:/login.php?erro=sessao'); exit; }
    if ($admin && $u['tipo']!=='admin_master') { log_acesso((int)$u['usuario_id'],'admin',403,1); header('Location:/login.php?erro=admin'); exit; }
    if ($u['status']!=='ativo') { header('Location:/login.php?erro=status'); exit; }
    if ($u['tipo']==='usuario_trial' && !empty($u['trial_fim']) && strtotime($u['trial_fim'])<time()) { header('Location:/plano.php?erro=trial'); exit; }
    $_SESSION['user']=$u; return $u;
}
