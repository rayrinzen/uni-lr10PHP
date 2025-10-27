<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Інформація про розробника</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Інформація про розробника</h1>
    <p>Цей блок тексту знаходиться в файлі <strong>developer.php</strong>.</p>
    
    <?php
    echo "<p>Зараз буде підключено вміст іншого файлу:</p>";
    include 'developer_info.html';
    ?>

    <p>Цей блок тексту знову знаходиться в файлі <strong>developer.php</strong>.</p>
    <br>
    <a href="index.html">На головну</a>
</body>
</html>