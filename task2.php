<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>анкета</title>
</head>
<body>

<?php
$errors = [];
$submitted = $_SERVER['REQUEST_METHOD'] === 'POST';

if ($submitted) {
    foreach (['fio', 'age', 'fav', 'agree'] as $field) {
        if (!isset($_POST[$field]) || $_POST[$field] === '') {
            $errors[$field] = true;
        }
    }

    if (isset($_POST['age']) && (int)$_POST['age'] < 14) {
        $errors['smallAge'] = true;
    }
}
?>


<form method="post">
    <div>
        <label>
            ФИО:
            <input name="fio" type="text">
        </label>
        <?php if (isset($errors['fio'])): ?>
            <p style="color: red">Заполните поле</p>
        <?php endif; ?>
    </div>

    <div>
        <label>
            Возраст:
            <input name="age" type="number">
        </label>
        <?php if (isset($errors['age'])): ?>
            <p style="color: red">Заполните поле</p>
        <?php endif; ?>

        <?php if (isset($errors['smallAge'])): ?>
            <p style="color: red">Возраст должен быть не менее 14 лет</p>
        <?php endif; ?>
    </div>

    <div>
        <label>
            Любимый язык программирования:
            <select name="fav">
                <option>PHP</option>
                <option>Python</option>
                <option>JavaScript</option>
                <option>C++</option>
            </select>
        </label>
        <?php if (isset($errors['fav'])): ?>
            <p style="color: red">Заполните поле</p>
        <?php endif; ?>
    </div>

    <div>
        <label>
            Согласен на обработку данных
            <input name="agree" type="checkbox">
        </label>
        <?php if (isset($errors['agree'])): ?>
            <p style="color: red">Без согласия анкета не принимается</p>
        <?php endif; ?>
    </div>

    <button type="submit">Отправить анкету</button>
</form>
</body>
</html>

<?php if ($submitted && isset($_POST['agree']) && empty($errors)): ?>
    <div style="border: 1px solid black; margin-top: 16px; padding-block: 16px; padding-inline: 32px; width: fit-content;">
        <h3>Анкета принята</h3>
        <h4>Имя: <?= htmlspecialchars($_POST['fio']) ?></h4>
        <h4>Возраст: <?= htmlspecialchars($_POST['age']) ?></h4>
        <h4>Любимый язык: <?= htmlspecialchars($_POST['fav']) ?></h4>
        <?php if ($_POST['fav'] === 'PHP'): ?>
            <p>(не)отличный выбор</p>
        <?php endif; ?>
    </div>
<?php endif; ?>
