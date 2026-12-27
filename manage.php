<?php
require 'config.php';
$cfg=[
 'students'=>['Étudiants','un étudiant',['name'=>['Nom','text'],'email'=>['Email','email']]],
 'specializations'=>['Spécialités','une spécialité',['code'=>['Code','text'],'name'=>['Intitulé','text']]],
 'criteria'=>['Critères','un critère',['name'=>['Critère','text'],'type'=>['Type','select'],'weight'=>['Poids (0 à 1)','number']]],
];
$t=$_GET['t']??'students'; if(!isset($cfg[$t])) $t='students';
[$label,$one,$fields]=$cfg[$t]; $msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  if(isset($_POST['delete'])){ $pdo->prepare("DELETE FROM $t WHERE id=?")->execute([(int)$_POST['delete']]); $msg='Élément supprimé.'; }
  else{
    $vals=[]; foreach($fields as $k=>$_) $vals[]=trim($_POST[$k]??'');
    $id=(int)($_POST['id']??0);
    if($id){ $set=implode(',',array_map(fn($k)=>"$k=?",array_keys($fields))); $pdo->prepare("UPDATE $t SET $set WHERE id=?")->execute([...$vals,$id]); $msg='Modifications enregistrées.'; }
    else{ $cols=implode(',',array_keys($fields)); $q=implode(',',array_fill(0,count($fields),'?')); $pdo->prepare("INSERT INTO $t ($cols) VALUES ($q)")->execute($vals); $msg='Élément ajouté.'; }
  }
}
$edit=null; if(isset($_GET['edit'])){ $s=$pdo->prepare("SELECT * FROM $t WHERE id=?"); $s->execute([(int)$_GET['edit']]); $edit=$s->fetch(); }
$rows=$pdo->query("SELECT * FROM $t ORDER BY id")->fetchAll();
$title=$label; require 'header.php'; ?>
<h1><?= h($label) ?></h1><p class="sub">Ajouter, modifier ou supprimer <?= h($one) ?>.</p>
<?php if($msg): ?><div class="alert ok"><?= h($msg) ?></div><?php endif; ?>
<?php if($t==='criteria'){ $w=array_sum(array_column($rows,'weight')); if(abs($w-1)>0.001) echo '<div class="alert warn">Somme des poids : '.number_format($w,2).' — elle doit valoir 1,00.</div>'; } ?>
<form class="card" method="post" action="manage.php?t=<?= h($t) ?>">
 <h2><?= $edit?'Modifier':'Ajouter' ?> <?= h($one) ?></h2>
 <input type="hidden" name="id" value="<?= h($edit['id']??0) ?>">
 <div class="row">
 <?php foreach($fields as $k=>[$fl,$ty]): $v=$edit[$k]??''; ?>
  <div><label for="<?= $k ?>"><?= h($fl) ?></label>
  <?php if($ty==='select'): ?>
   <select id="<?= $k ?>" name="<?= $k ?>"><option value="max" <?= $v=='max'?'selected':'' ?>>Maximiser</option><option value="min" <?= $v=='min'?'selected':'' ?>>Minimiser</option></select>
  <?php elseif($ty==='number'): ?>
   <input id="<?= $k ?>" type="number" step="0.01" min="0" max="1" name="<?= $k ?>" value="<?= h($v) ?>" required>
  <?php else: ?>
   <input id="<?= $k ?>" type="<?= $ty ?>" name="<?= $k ?>" value="<?= h($v) ?>" <?= $k==='email'?'':'required' ?>>
  <?php endif; ?></div>
 <?php endforeach; ?>
  <div><button class="btn" type="submit">Enregistrer</button> <?php if($edit): ?><a class="btn ghost" href="manage.php?t=<?= h($t) ?>">Annuler</a><?php endif; ?></div>
 </div>
</form>
<div class="card"><table><thead><tr><th>#</th><?php foreach($fields as [$fl]) echo '<th>'.h($fl).'</th>'; ?><th></th></tr></thead><tbody>
<?php if(!$rows): ?><tr><td colspan="9">Aucun élément. Utilisez le formulaire ci-dessus pour en ajouter.</td></tr><?php endif;
foreach($rows as $r): ?><tr><td><?= $r['id'] ?></td>
<?php foreach($fields as $k=>$_): $v=$r[$k]; if($k==='type') $v=$v==='max'?'Maximiser':'Minimiser'; echo '<td>'.h($v).'</td>'; endforeach; ?>
<td class="actions"><a class="btn sm ghost" href="manage.php?t=<?= h($t) ?>&edit=<?= $r['id'] ?>">Modifier</a>
<form method="post" action="manage.php?t=<?= h($t) ?>" style="display:inline" onsubmit="return confirm('Supprimer cet élément ?')"><button class="btn sm del" name="delete" value="<?= $r['id'] ?>">Supprimer</button></form></td></tr>
<?php endforeach; ?></tbody></table></div>
<?php require 'footer.php'; ?>
