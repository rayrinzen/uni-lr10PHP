<?php

$input_text = "";
$result_text = "";


if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['text_input'])) {
    

    $input_text = $_POST['text_input'];
 
    $pattern = '/(\p{L}{8,})/u';

   
    $callback = function($matches) {
      
        return mb_substr($matches[1], 0, 6, 'UTF-8') . '*';
    };

  
    $result_text = preg_replace_callback($pattern, $callback, $input_text);
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Завдання 3: Обрізка слів</title>
    <link rel="stylesheet" href="../1/style.css">
    
</head>
<body>
    <div class="container">
        <h1>Завдання 3: Обрізка довгих слів</h1>
        <p>Введіть текст. Слова, довші за 7 символів (наприклад, "транспортер"), будуть скорочені до 6 символів + * ("трансп*").</p>
        
        <form action="index.php" method="POST">
            <textarea name="text_input" 
                      placeholder="Приклад: я купив бронетранспортер учора."><?php echo htmlspecialchars($input_text); ?></textarea>
            <br><br>
            <button type="submit"> Обрізати!</button>
        </form>

        <?php if (!empty($result_text)):  ?>
            <hr style="margin-top: 25px;">
            <h3>Оригінальний текст:</h3>
            <pre><?php echo htmlspecialchars($input_text); ?></pre>

            <h3>Результат:</h3>
            <pre><?php echo htmlspecialchars($result_text); ?></pre>
        <?php endif; ?>

        <br>
        <a href="../1/index.html">На головну Лабораторної №10</a>
    </div>
</body>
</html>