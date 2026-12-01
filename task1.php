<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>таблица умножения</title>
</head>
<body>
    <form method="GET" action="">
    <select name="n" id="number">
        <?php for ($num = 2; $num <= 9; $num++): ?>
                <?php $selected = (isset($_GET['n']) && (int)$_GET['n'] === $num) ? 'selected' : ''; ?>
                <option value="<?= $num ?>" <?= $selected ?>><?= $num ?></option>
            <?php endfor; ?>
    </select>
    <button type="submit" >показать</button>

    <?php
    if (isset($_GET['n'])) {
        $n = (int)$_GET['n'];

        echo "<h2>таблица умножения на {$n}</h2>";
        echo "<table border='1'>";

        for ($i = 1; $i <= 10; $i++) {
            $res = $n * $i;

            $rowStyle = ($res % 2 === 0) ? ' style="background:#ffe9d2"' : '';

            echo "<tr{$rowStyle}>";
            echo "<td>{$n} &times; {$i}</td>";
            echo "<td>{$res}</td>";
            echo "</tr>";
        }

        echo "</table>";
    } else {
        echo "<p>выберите число и нажмите \"показать\"</p>";
    }
    ?>
</form>
</body>
</html>
