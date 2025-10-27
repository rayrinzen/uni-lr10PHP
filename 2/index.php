<?php

session_start();

$base_hp = 10;

$page = $_GET['page'] ?? 'menu'; 


switch ($page) {

    case 'game1':
       
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['guess'])) {
            
            
            $player_guess = (int)$_POST['guess'];
            $server_choice = rand(1, 3);
            $damage = rand(1, 4);
            $log_message = "";

            
            if ($player_guess === $server_choice) {
               
                $_SESSION['player_hp'] -= $damage;
                $log_message = " Сервер вгадав (ви: $player_guess, він: $server_choice) і завдав вам $damage шкоди";
            } else {
                
                $_SESSION['server_hp'] -= $damage;
                $log_message = " Ви завдали серверу $damage шкоди (ви: $player_guess, він: $server_choice)";
            }
            
          
            $_SESSION['game_log'][] = $log_message;

         
            if ($_SESSION['player_hp'] <= 0 || $_SESSION['server_hp'] <= 0) {
                
                $_SESSION['winner'] = ($_SESSION['player_hp'] <= 0) ? "Система" : "Гравець";
                
              
                header('Location: index.php?module=games&page=game1over');
                exit;
            }

         
            header('Location: index.php?page=game1');
            exit;
        }

     
        if (!isset($_SESSION['player_hp'])) {
       
            header('Location: index.php?page=restart');
            exit;
        }
        
        break; 

 
    case 'game1over':
   
        if (!isset($_SESSION['winner'])) {
            header('Location: index.php?page=menu');
            exit;
        }
   
        $winner_name = $_SESSION['winner'];
        $final_player_hp = $_SESSION['player_hp'];
        $final_server_hp = $_SESSION['server_hp'];
        
        break; 


    case 'restart':
 
        $_SESSION['player_hp'] = $base_hp;
        $_SESSION['server_hp'] = $base_hp;
        $_SESSION['game_log'] = ["Розпочато нову гру. У вас $base_hp HP."];
        unset($_SESSION['winner']);
        
    
        header('Location: index.php?page=game1');
        exit;

    
    case 'menu':
    default:
     
        break;
}


?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Міні-гра: Симулятор поєдинку</title>
    <link rel="stylesheet" href="../1/style.css">
 
</head>
<body>
    <div class="container">

        <?php  ?>
        <?php if ($page === 'menu'): ?>
            <h1>Ласкаво просимо!</h1>
            <h2>Міні-гра: Симулятор поєдинку</h2>
            <p>Спробуйте перемогти комп'ютер, вгадуючи його число.</p>
            <a href="index.php?page=restart"><button>Почати нову гру</button></a>
            <br><br>
            <a href="index.html">На головну Лабораторної №10</a>
        
        <?php ?>
        <?php elseif ($page === 'game1'): ?>
            <h1>Іде поєдинок!</h1>
            
            <?php
              
                $player_hp_percent = max(0, ($_SESSION['player_hp'] / $base_hp) * 100);
                $server_hp_percent = max(0, ($_SESSION['server_hp'] / $base_hp) * 100);
            ?>

            <h3>Ви (Гравець)</h3>
            <div class="hp-bar player-hp">
                <div class="hp" style="width: <?php echo $player_hp_percent; ?>%;">
                    <?php echo $_SESSION['player_hp'] . ' / ' . $base_hp; ?> HP
                </div>
            </div>

            <h3>Противник (Система)</h3>
            <div class="hp-bar server-hp">
                <div class="hp" style="width: <?php echo $server_hp_percent; ?>%;">
                    <?php echo $_SESSION['server_hp'] . ' / ' . $base_hp; ?> HP
                </div>
            </div>
            
            <hr>

            <form action="index.php?page=game1" method="POST">
                <h3>Ваш хід!</h3>
                <p>Оберіть число (зброю):</p>
                <label><input type="radio" name="guess" value="1" required> 1</label>
                <label><input type="radio" name="guess" value="2"> 2</label>
                <label><input type="radio" name="guess" value="3"> 3</label>
                <br><br>
                <button type="submit">Атакувати!</button>
            </form>

            <h3>Лог поєдинку:</h3>
            <div class="log">
                <?php 
              
                if(isset($_SESSION['game_log'])) {
                    foreach (array_reverse($_SESSION['game_log']) as $message) {
                        echo "<p>$message</p>";
                    }
                }
                ?>
            </div>
            <br>
            <a href="index.php?page=restart">Почати гру заново</a>

        <?php  ?>
        <?php elseif ($page === 'game1over'): ?>
            
            <h1>Гру завершено!</h1>
            <h2>Переміг: <?php echo $winner_name; ?></h2>
            <hr>
            <h3>Фінальний рахунок:</h3>
            <p><strong>Гравець:</strong> <?php echo $final_player_hp; ?> HP</p>
            <p><strong>Система:</strong> <?php echo $final_server_hp; ?> HP</p>
            <br>
            <a href="index.php?page=restart"><button>Зіграти ще раз</button></a>
            <br><br>
            <a href="index.php?page=menu">Повернутись у меню</a>

        <?php endif; ?>

    </div>
</body>
</html>