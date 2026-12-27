<?php
require 'config.php';
$sid=(int)($_GET['student']??$_POST['student']??0); $msg='';
$students=$pdo->query("SELECT * FROM students ORDER BY name")->fetchAll();
$specs=$pdo->query("SELECT * FROM specializations ORDER BY id")->fetchAll();
$crit=$pdo->query("SELECT * FROM criteria ORDER BY id")->fetchAll();
if($sid && $_SERVER['REQUEST_METHOD']==='POST'){
  $st=$pdo->prepare("INSERT INTO evaluations (student_id,specialization_id,criterion_id,score) VALUES (?,?,?,?) ON DUPLICATE KEY UPDATE score=VALUES(score)");
  foreach(($_POST['s']??[]) as $sp=>$cs) foreach($cs as $c=>$v){ $v=(int)$v; if($v>=1&&$v<=10) $st->execute([$sid,(int)$sp,(int)$c,$v]); }
  $msg='Évaluation enregistrée.';
}
$val=[]; if($sid){ $q=$pdo->prepare("SELECT * FROM evaluations WHERE student_id=?"); $q->execute([$sid]); foreach($q as $e) $val[$e['specialization_id']][$e['criterion_id']]=$e['score']; }
$title='Évaluation'; require 'header.php'; ?>
<h1>Évaluation</h1><p class="sub">Notez chaque spécialité de 1 à 10. Pour « Difficulté », une note élevée signifie une difficulté plus grande.</p>
<?php if($msg): ?><div class="alert ok"><?= h($msg) ?> <a href="results.php?student=<?= $sid ?>">Voir les résultats</a></div><?php endif; ?>
<form class="card" method="get"><div class="row"><div><label for="student">Étudiant</label>
<select id="student" name="student" onchange="this.form.submit()"><option value="">Choisir un étudiant…</option>
<?php foreach($students as $s) echo '<option value="'.$s['id'].'"'.($s['id']==$sid?' selected':'').'>'.h($s['name']).'</option>'; ?></select></div>
<div><button class="btn ghost">Charger</button></div></div></form>
<?php if($sid): ?>
<form class="card" method="post" style="overflow-x:auto"><input type="hidden" name="student" value="<?= $sid ?>">
<table><thead><tr><th>Spécialité</th><?php foreach($crit as $c) echo '<th>'.h($c['name']).'<br><small>'.($c['type']=='max'?'max':'min').' · '.h($c['weight']).'</small></th>'; ?></tr></thead><tbody>
<?php foreach($specs as $sp): ?><tr><td><b><?= h($sp['code']) ?></b> <?= h($sp['name']) ?></td>
<?php foreach($crit as $c): ?><td><input class="score" type="number" min="1" max="10" required name="s[<?= $sp['id'] ?>][<?= $c['id'] ?>]" value="<?= h($val[$sp['id']][$c['id']]??'') ?>"></td><?php endforeach; ?></tr>
<?php endforeach; ?></tbody></table><p><button class="btn">Enregistrer l'évaluation</button></p></form>
<?php endif; require 'footer.php'; ?>
