<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>таблица умножения</title>
</head>
<body>
<?php if (!isset($_GET['n'])): ?>
    <h2>Выберите число и нажмите "Показать"</h2>
<?php endif; ?>
<form method="get">
    <select name="n">
        <?php for ($i = 2; $i <= 9; $i++): ?>
            <option value="<?= $i ?>"><?= $i ?></option>
        <?php endfor; ?>
    </select>
    <button type="submit">показать</button>
</form>
<?php if (isset($_GET['n'])): ?>
    <?php $n = (int)($_GET['n']); ?>
    <h2>Таблица умножения на <?= $n ?></h2>
    <table border="1">
        <?php for ($i = 1; $i <= 10; $i++):
            $result = $n * $i;
            $style = $result % 2 === 0 ? ' style="background:#ffe9d2"' : '';
            ?>
            <tr<?= $style ?>>
                <td><?= $n ?> × <?= $i ?></td>
                <td><?= $result ?></td>
            </tr>
        <?php endfor; ?>
    </table>
<?php endif; ?>
</body>
</html>