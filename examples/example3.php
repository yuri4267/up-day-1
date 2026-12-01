<form method="get">
    <input type="text" name="username" placeholder="Ваше имя">
    <button type="submit">Поздороваться</button>
</form>

<?php
if (isset($_GET['username']) && $_GET['username'] !== '') {
    $user = htmlspecialchars($_GET['username']);
    echo "<p>Здравствуйте, <b>$user</b>!</p>";
} else {
    echo "<p>Введите имя и нажмите кнопку.</p>";
}
?>