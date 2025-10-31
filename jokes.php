<?php
try {
    // Dòng 3: Bao gồm kết nối cơ sở dữ liệu
    include __DIR__ . '/includes/DatabaseConnection.php';

    // Dòng 4: BẮT BUỘC phải bao gồm file chứa hàm totalJokes()
    include __DIR__ . '/includes/DatabaseFunctions.php'; 
    
    $sql = 'SELECT joke.id, joketext, jokedate, author.name AS authorName, categoryName
            FROM joke
            INNER JOIN author ON authorid = author.id
            INNER JOIN category ON categoryid = category.id
            ORDER BY jokedate DESC';

    $jokes = $pdo->query($sql);

    $title = 'Joke list';
    
    // Dòng 14 (nơi lỗi xảy ra): Bây giờ hàm totalJokes() đã được định nghĩa
    $totalJokes = totalJokes($pdo); 
    
    ob_start();
    include __DIR__ . '/templates/jokes.html.php';
    $output = ob_get_clean();
} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Database error: ' . $e->getMessage();
}

include __DIR__ . '/templates/layout.html.php';
?>