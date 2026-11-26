<?php require '../config/database.php';$pageTitle='Tarefas';$status=$_GET['status']??'';$sql='SELECT * FROM tarefas';if ($status !== '') {
    $stmt = $pdo->prepare('SELECT * FROM tarefas WHERE status = ? ORDER BY prazo');
    $stmt->execute([$status]);
    $tarefas = $stmt->fetchAll();
} else {
    $tarefas = $pdo->query('SELECT * FROM tarefas ORDER BY prazo')->fetchAll();
}require '../includes/header.php';?><div class="head"><div><h1>Tarefas</h1><p class="muted">Cadastre e acompanhe as atividades.</p></div><a class="btn red" href="excluir.php?id=<?=$t['id']?>" onclick="return confirmarExclusao('<?=htmlspecialchars(addslashes($t['titulo']), ENT_QUOTES)?>')">Excluir</a></td></tr><?php endforeach;?></table></div></section><?php require '../includes/footer.php';?>
                                                                                                                                          
 
 