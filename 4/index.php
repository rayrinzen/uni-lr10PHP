<?php

function mb_strrev($str, $encoding = 'UTF-8'){
    $rev = '';
    $len = mb_strlen($str, $encoding);
    for($i = $len - 1; $i >= 0; $i--){
        $rev .= mb_substr($str, $i, 1, $encoding);
    }
    return $rev;
}


$input_text = "";
$transformed_text = "";
$result_stats = "";


if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['text_input'])) {
    
    $input_text = $_POST['text_input'];

   
    $sentences_for_stats = preg_split('/[.!?]+/u', $input_text, -1, PREG_SPLIT_NO_EMPTY);
    $total_sentences = count($sentences_for_stats);

  
    preg_match_all('/\p{L}+/u', $input_text, $all_words_matches);
    $all_words = $all_words_matches[0];
    $total_words = count($all_words);

   
    $total_chars = 0;
    foreach ($all_words as $word) {
        $total_chars += mb_strlen($word, 'UTF-8');
    }


    $avg_sentence_len = ($total_sentences > 0) ? round($total_words / $total_sentences, 2) : 0;
    $avg_word_len = ($total_words > 0) ? round($total_chars / $total_words, 3) : 0; 

    $result_stats = "середня довжина речення – $avg_sentence_len слова, середня довжина слова – $avg_word_len символів.";

    
    $sentences = preg_split('/[.!?]+/u', $input_text, -1, PREG_SPLIT_NO_EMPTY);
    preg_match_all('/[.!?]+/u', $input_text, $delimiter_matches);
    $delimiters = $delimiter_matches[0];

    $sentences = array_reverse($sentences);
    $delimiters = array_reverse($delimiters);

    $final_parts = [];

 
    foreach ($sentences as $index => $sentence) {
     
        preg_match_all('/\p{L}+/u', $sentence, $word_matches);
        $words_in_sentence = $word_matches[0];
        
       
        $words_in_sentence = array_reverse($words_in_sentence);
        
        $reversed_letter_words = [];
       
        foreach ($words_in_sentence as $word) {
            $reversed_letter_words[] = mb_strrev($word);
        }
        
    
        $new_sentence_str = implode(' ', $reversed_letter_words);
        
   
        $delimiter = $delimiters[$index] ?? '';
        $final_parts[] = trim($new_sentence_str . $delimiter);
    }
    
  
    $transformed_text = implode(' ', $final_parts);
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Завдання 4: Аналіз тексту</title>
    <link rel="stylesheet" href="../1/style.css">
    
</head>
<body>
    <div class="container">
        <h1>Завдання 4: Аналіз та трансформація тексту</h1>
        
        <form action="index.php" method="POST">
            <textarea name="text_input" 
                      placeholder="Введення: Мого собаку звуть Мухтар. Вона знає багато команд."><?php echo htmlspecialchars($input_text); ?></textarea>
            <br><br>
            <button type="submit">Трансформувати</button>
        </form>

        <?php if (!empty($transformed_text)): ?>
            <hr style="margin-top: 25px;">
            <h3>Результат:</h3>
            
            <pre><?php echo htmlspecialchars('«' . $transformed_text . '» - ' . $result_stats); ?></pre>
            
            <h3>Оригінальний текст:</h3>
            <pre><?php echo htmlspecialchars($input_text); ?></pre>
        <?php endif; ?>

        <br>
        <a href="../1/index.html">На головну Лабораторної №10</a>
    </div>
</body>
</html>