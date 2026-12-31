<?php
// PHP básico: variáveis e exibição na página
$nome = "Estevão Freitas";
$curso = "Técnico em Informática (ETEC)";
$tecnologias = ["HTML", "CSS", "JavaScript", "PHP", "MySQL"];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head><meta charset="UTF-8"><title>PHP Básico</title></head>
<body>
  <h1>Olá, eu sou <?= htmlspecialchars($nome) ?></h1>
  <p>Curso: <?= htmlspecialchars($curso) ?></p>
  <ul>
    <?php foreach ($tecnologias as $tec): ?>
      <li><?= htmlspecialchars($tec) ?></li>
    <?php endforeach; ?>
  </ul>
</body>
</html>
