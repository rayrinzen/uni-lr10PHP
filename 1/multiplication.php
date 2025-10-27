<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Таблиця множення</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Таблиця множення (10x10)</h1>
    <table class="multi-table">
        <?php
        echo "<tr>";
        echo "<th>&times;</th>"; 
        for ($col = 1; $col <= 10; $col++) {
            echo "<th>$col</th>";
        }
        echo "</tr>";

        for ($row = 1; $row <= 10; $row++) {
            echo "<tr>";
            echo "<th>$row</th>"; 
            for ($col = 1; $col <= 10; $col++) {
                $result = $row * $col;
                echo "<td>$result</td>";
            }
            echo "</tr>";
        }
        ?>
    </table>
    <br>
    <a href="index.html">На головну</a>
</body>
</html>