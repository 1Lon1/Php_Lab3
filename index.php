<?php

$student_surname = "Чуфаров";
$student_name = "Сергей";
$student_patronymic = "Борисович";
$student_group = "241-351";
$lab_number = "3";
$lab_title = "GET-параметры. Накопление строки.";

$page_title = "$student_surname $student_name $student_patronymic, $student_group, ЛР №$lab_number: $lab_title";

// ==================== ЛОГИКА РАБОТЫ С GET-ПАРАМЕТРАМИ ====================
// Параметры:
// ?str=текущая_строка  - текущее значение (накопленные цифры)
// ?key=цифра           - нажатая цифра
// ?reset=1             - сброс
// ?count=счетчик       - счетчик нажатий

// Инициализация переменных
$current_str = '';      // текущая строка в окне
$click_count = 0;       // счетчик нажатий

// 1. Если передан параметр str (предыдущее состояние) - восстанавливаем
if (isset($_GET['str'])) {
    $current_str = $_GET['str'];
}
if (isset($_GET['count'])) {
    $click_count = (int)$_GET['count'];
}

// 3. Обработка нажатия цифр (key)
if (isset($_GET['key'])) {
    $key = $_GET['key'];
    
    // Проверяем, что это цифра от 0 до 9
    if (is_numeric($key) && strlen($key) == 1 && $key >= 0 && $key <= 9) {
        $current_str .= $key;  // добавляем цифру в конец
        $click_count++;         // увеличиваем счетчик ТОЛЬКО для цифр
    }
}


if (isset($_GET['reset'])) {
    $current_str = '';      


}

//////////////////////////////////////////////////////////////////////////
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="header-container">
            <div class="logo-container">
                <svg width="50" height="50" viewBox="0 0 100 100">
                    <rect x="20" y="60" width="60" height="15" fill="white" rx="3"/>
                    <rect x="30" y="25" width="8" height="35" fill="white"/>
                    <rect x="45" y="25" width="8" height="35" fill="white"/>
                    <rect x="60" y="25" width="8" height="35" fill="white"/>
                    <polygon points="20,25 50,5 80,25" fill="white" stroke="white" stroke-width="2"/>
                    <text x="50" y="75" font-size="14" text-anchor="middle" fill="#3498db" font-family="Arial" font-weight="bold">МПУ</text>
                </svg>
                <div class="logo-text">
                    <?php echo "$student_surname $student_name $student_patronymic"; ?><br>
                    <small><?php echo "$student_group, ЛР №$lab_number"; ?></small>
                </div>
            </div>
        </div>
    </header>

    <main>
        <section id="calculator">
            
            <div class="calculator">
                <div class="display">
                    <?php if ($current_str === ''): ?>
                        <span class="empty-display">[ пусто ]</span>
                    <?php else: ?>
                        <?php echo htmlspecialchars($current_str); ?>
                    <?php endif; ?>
                </div>
                

                <div class="buttons">
                    <?php
                    for ($i = 1; $i <= 9; $i++) {
                        $url = "?str=" . urlencode($current_str) . 
                               "&key=" . $i . 
                               "&count=" . $click_count;
                        echo '<a href="' . $url . '" class="btn">' . $i . '</a>';
                    }
                    ?>
                </div>
                

                <div class="zero-container">
                    <?php
                    $url_zero = "?str=" . urlencode($current_str) . 
                                "&key=0" . 
                                "&count=" . $click_count;
                    ?>
                    <a href="<?php echo $url_zero; ?>" class="btn btn-zero">0</a>
                </div>
                

                <?php
                $reset_url = "?reset=1&count=" . $click_count;
                ?>
                <a href="<?php echo $reset_url; ?>" class="btn btn-reset">СБРОС</a>
            </div>
        </section>
    </main>

    
    <footer id="footer">
        <div class="footer-container">
            <div class="footer-info">
                <p><?php echo "$student_surname $student_name $student_patronymic, $student_group"; ?></p>
                <p>ЛР №<?php echo $lab_number; ?></p>
            </div>
            <div class="footer-date">
                <p>Сформировано <?php 
                    date_default_timezone_set('Europe/Moscow');
                    echo date('d.m.Y в H:i:s'); 
                ?></p>
                <p class="counter-footer">Всего нажатий: <?php echo $click_count; ?></p>
            </div>
        </div>
    </footer>
</body>
</html>