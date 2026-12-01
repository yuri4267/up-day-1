<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Визитка</title></head>
<body>
<?php
$name = "Иван Петров";
$group = "ИС-21";
$year = date("Y");   // текущий год подставится сам
?>
<h1><?= $name ?></h1>
<p>Студент группы <b><?= $group ?></b></p>
<footer>© <?= $year ?></footer>
</body>
</html>