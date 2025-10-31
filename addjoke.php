<?php
include __DIR__ . '/includes/DatabaseConnection.php';

// KIỂM TRA: Đảm bảo cả 3 trường cần thiết đều được gửi lên
if (isset($_POST['joketext']) && isset($_POST['categoryid']) && isset($_POST['authorid'])) {
    try {
        // CẬP NHẬT SQL: Bao gồm authorid và categoryid
        $sql = 'INSERT INTO joke (joketext, jokedate, authorid, categoryid)
                VALUES (:joketext, CURDATE(), :authorid, :categoryid)'; 
        
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':joketext', $_POST['joketext']);
        $stmt->bindValue(':categoryid', $_POST['categoryid']);
        $stmt->bindValue(':authorid', $_POST['authorid']); // Liên kết giá trị Author
        
        $stmt->execute();
        
        header('location: jokes.php');
        exit();
    } catch (PDOException $e) {
        $title = 'Error adding joke';
        // Hiển thị lỗi nếu có vấn đề về Database (bao gồm lỗi Foreign Key 1452)
        $output = 'Database error: ' . $e->getMessage(); 
    }
} else {
    try {
        // LẤY DANH SÁCH: Truy vấn danh sách Authors (Tác giả)
        $sqlAuthors = 'SELECT id, name FROM author';
        $authors = $pdo->query($sqlAuthors)->fetchAll(); 
        
        // LẤY DANH SÁCH: Truy vấn danh sách Category (Thể loại)
        $sqlCategories = 'SELECT id, categoryName FROM category';
        $categories = $pdo->query($sqlCategories)->fetchAll(); 
        
    } catch (PDOException $e) {
        // Xử lý lỗi nếu không thể lấy data
        $title = 'Database Error';
        $output = 'Could not fetch required data (authors or categories): ' . $e->getMessage();
        include __DIR__ . '/templates/layout.html.php';
        exit();
    }
    
    $title = 'Add a new joke';
    ob_start();
    // Chuyển $authors và $categories sang template
    include __DIR__ . '/templates/addjoke.html.php'; 
    $output = ob_get_clean();
}

include __DIR__ . '/templates/layout.html.php';
?>