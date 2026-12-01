<h2>Мои любимые предметы</h2>
<ul>
    <?php
    $subjects = ["Математика", "Информатика", "Физкультура"];
    foreach ($subjects as $s) {
        echo "<li>$s</li>";
    }
    ?>
</ul>