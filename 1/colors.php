<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Таблиця кольорів HTML</title>
    <link rel="stylesheet" href="../1/style.css">
</head>
<body>
    <h1>Таблиця базових кольорів HTML</h1>
    <table class="colors-table">
        <tr>
            <th>Назва кольору</th>
            <th>Колір</th>
            <th>HEX-код</th>
        </tr>
        <?php
        $basic_colors = [
            'Black'   => '#000000', 'Silver'  => '#C0C0C0', 'Gray'    => '#808080',
            'White'   => '#FFFFFF', 'Maroon'  => '#800000', 'Red'     => '#FF0000',
            'Purple'  => '#800080', 'Fuchsia' => '#FF00FF', 'Green'   => '#008000',
            'Lime'    => '#00FF00', 'Olive'   => '#808000', 'Yellow'  => '#FFFF00',
            'Navy'    => '#000080', 'Blue'    => '#0000FF', 'Teal'    => '#008080',
            'Aqua'    => '#00FFFF'
        ];

        foreach ($basic_colors as $name => $hex) {
            echo "<tr>";
            echo "<td>$name</td>";
            echo "<td style='background-color: $hex;'></td>";
            echo "<td>$hex</td>";
            echo "</tr>";
        }
        ?>
    </table>
    <br>
    <a href="index.html">На головну</a>
</body>
</html>