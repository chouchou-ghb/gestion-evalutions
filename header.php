<?php require_once 'config.php'; $page = basename($_SERVER['SCRIPT_NAME']); $t0 = $_GET['t'] ?? '';
function nav($href, $label, $on) { return '<a href="'.$href.'"'.($on?' class="on"':'').'>'.$label.'</a>'; } ?>
<!DOCTYPE html>
<html lang="fr"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= h($title ?? 'DSS') ?> · DSS Spécialités</title>
<link rel="stylesheet" href="assets/style.css"></head><body>
<header class="top"><div class="wrap bar">
  <a class="brand" href="index.php">DSS Spécialités<small>Université de Guelma · ISIL</small></a>
  <nav><?= nav('index.php','Accueil',$page=='index.php') ?>
  <?= nav('manage.php?t=students','Étudiants',$page=='manage.php'&&$t0=='students') ?>
  <?= nav('manage.php?t=specializations','Spécialités',$page=='manage.php'&&$t0=='specializations') ?>
  <?= nav('manage.php?t=criteria','Critères',$page=='manage.php'&&$t0=='criteria') ?>
  <?= nav('evaluate.php','Évaluation',$page=='evaluate.php') ?>
  <?= nav('results.php','Résultats',$page=='results.php') ?></nav></div></header>
<main class="wrap">
