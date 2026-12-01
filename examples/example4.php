<form method="post">
    <input type="number" name="a" placeholder="Число 1" required>
    <input type="number" name="b" placeholder="Число 2" required>
    <button type="submit">Сложить</button>
</form>

<?php
if (isset($_POST['a'], $_POST['b'])) {
    $a = (float)$_POST['a'];   // приводим строку к числу
    $b = (float)$_POST['b'];
    $sum = $a + $b;
    echo "<p>Результат: $a + $b = <b>$sum</b></p>";
}
?>