<?php $title='Accueil'; require 'header.php';
$n=fn($t)=>$pdo->query("SELECT COUNT(*) FROM $t")->fetchColumn();
$sum=$pdo->query("SELECT COALESCE(SUM(weight),0) FROM criteria")->fetchColumn(); ?>
<h1>Choisir sa spécialité universitaire</h1>
<p class="sub">Comparez les spécialités selon vos critères pondérés et obtenez une recommandation.</p>
<?php if(abs($sum-1)>0.001): ?><div class="alert warn">La somme des poids des critères vaut <?= h(number_format($sum,2)) ?> (elle devrait être 1,00). <a href="manage.php?t=criteria">Corriger les poids</a></div><?php endif; ?>
<div class="grid">
 <a class="stat" href="manage.php?t=students"><b><?= $n('students') ?></b>Étudiants</a>
 <a class="stat" href="manage.php?t=specializations"><b><?= $n('specializations') ?></b>Spécialités</a>
 <a class="stat" href="manage.php?t=criteria"><b><?= $n('criteria') ?></b>Critères</a>
 <a class="stat" href="evaluate.php"><b><?= $n('evaluations') ?></b>Notes saisies</a>
</div>
<div class="card"><h2>Démarche</h2>
<ol><li>Ajoutez l'étudiant, les spécialités et les critères avec leurs poids.</li>
<li>Notez chaque spécialité de 1 à 10 pour chaque critère (<a href="evaluate.php">Évaluation</a>).</li>
<li>Consultez le classement et la recommandation (<a href="results.php">Résultats</a>).</li></ol>
<a class="btn" href="evaluate.php">Commencer une évaluation</a></div>
<?php require 'footer.php'; ?>
