<?php
require 'config.php';
$sid=(int)($_GET['student']??0);
$students=$pdo->query("SELECT * FROM students ORDER BY name")->fetchAll();
$specs=$pdo->query("SELECT * FROM specializations ORDER BY id")->fetchAll();
$crit=$pdo->query("SELECT * FROM criteria ORDER BY id")->fetchAll();
$res=[]; $complete=true; $ties=[]; $norm=[];
if($sid){
  $q=$pdo->prepare("SELECT * FROM evaluations WHERE student_id=?"); $q->execute([$sid]); $v=[];
  foreach($q as $e) $v[$e['specialization_id']][$e['criterion_id']]=(float)$e['score'];
  foreach($specs as $sp) foreach($crit as $c) if(!isset($v[$sp['id']][$c['id']])) $complete=false;
  if($complete && $specs && $crit){
    require_once 'wsm.php';                       // module de calcul (somme pondérée)
    extract(calculerWSM($specs,$crit,$v));        // fournit $res, $norm et $ties
  
  }
}
$title='Résultats'; require 'header.php'; ?>
<h1>Résultats</h1><p class="sub">Classement obtenu avec le modèle de la somme pondérée.</p>
<form class="card" method="get"><div class="row"><div><label for="student">Étudiant</label>
<select id="student" name="student" onchange="this.form.submit()"><option value="">Choisir un étudiant…</option>
<?php foreach($students as $s) echo '<option value="'.$s['id'].'"'.($s['id']==$sid?' selected':'').'>'.h($s['name']).'</option>'; ?></select></div>
<div><button class="btn ghost">Afficher</button></div></div></form>
<?php if(isset($_GET['saved'])&&$complete): ?><div class="alert ok">Évaluation enregistrée : voici vos résultats.</div><?php endif; ?>
<?php if($sid && !$complete): ?><div class="alert warn">L'évaluation est incomplète. <a href="evaluate.php?student=<?= $sid ?>">Compléter les notes</a></div><?php endif;
if($res): $top=$res[0]; $topTie=count(array_filter($res,fn($r)=>number_format($r['score'],6)==number_format($top['score'],6)))>1; ?>
<?php if($topTie): ?><div class="alert warn">Égalité : plusieurs spécialités ont le même score maximal (<?= h(number_format($top['score'],4)) ?>). Précisez vos notes pour les départager.</div><?php endif; ?>
<div class="win"><h2>Recommandation : <?= h($top['name']) ?></h2><p>Score global <?= number_format($top['score'],4) ?> sur 1,0000<?= $topTie?' (à égalité)':'' ?></p></div>
<p><a class="btn" href="#graphique">Voir le graphique des scores</a> <a class="btn ghost" href="evaluate.php?student=<?= $sid ?>">Modifier mes notes</a> <a class="btn ghost" href="javascript:window.print()">Imprimer</a></p>
<div class="card"><h2>Classement</h2><table><thead><tr><th>Rang</th><th>Spécialité</th><th class="num">Score</th><th></th><th>Remarque</th></tr></thead><tbody>
<?php foreach($res as $i=>$r): $isTie=in_array(number_format($r['score'],6),$ties); ?>
<tr class="<?= $i==0?'first':'' ?>"><td><?= $i+1 ?></td><td><b><?= h($r['code']) ?></b> <?= h($r['name']) ?></td><td class="num"><?= number_format($r['score'],4) ?></td>
<td><div class="bar-in"><i style="width:<?= round($r['score']*100) ?>%"></i></div></td><td><?= $isTie?'Égalité':'' ?></td></tr>
<?php endforeach; ?></tbody></table></div>
<div class="card" style="overflow-x:auto"><h2>Détail du calcul</h2>
<p class="sub">Dans chaque case : la note saisie, la valeur normalisée r (max : x / max de la colonne ; min : min de la colonne / x) et la contribution poids × r. Le score global est la somme des contributions de la ligne.</p>
<table><thead><tr><th>Spécialité</th><?php foreach($crit as $c) echo '<th>'.h($c['name']).'<br><small>'.($c['type']=='max'?'max':'min').' · poids '.h($c['weight']).'</small></th>'; ?><th class="num">Score global</th></tr></thead><tbody>
<?php foreach($res as $r): ?><tr><td><b><?= h($r['code']) ?></b></td>
<?php foreach($crit as $c): $n=$norm[$r['id']][$c['id']]; ?><td>note <?= (int)$v[$r['id']][$c['id']] ?><br>r = <?= number_format($n,3) ?><br><b><?= number_format($c['weight']*$n,4) ?></b></td><?php endforeach; ?>
<td class="num"><b><?= number_format($r['score'],4) ?></b></td></tr>
<?php endforeach; ?></tbody></table></div>
<div class="card" id="graphique"><h2>Graphique des scores</h2><canvas id="ch" height="110"></canvas></div>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>new Chart(document.getElementById('ch'),{type:'bar',data:{labels:<?= json_encode(array_column($res,'code')) ?>,datasets:[{label:'Score global',data:<?= json_encode(array_map(fn($r)=>round($r['score'],4),$res)) ?>,backgroundColor:'#1d4ed8'}]},options:{scales:{y:{min:0,max:1}},plugins:{legend:{display:false}}}});</script>
<?php endif; require 'footer.php'; ?>
