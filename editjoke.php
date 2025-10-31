<?php
// editjoke.php - Hoàn thành phần "Implementing editing jokes"
include __DIR__ . '/includes/DatabaseConnection.php';

// Kiểm tra nếu dữ liệu POST được gửi lên (khi người dùng nhấn nút Save)
if (isset($_POST['joketext']) && isset($_POST['authorid']) && isset($_POST['categoryid'])) { 
    // Xử lý POST: Cập nhật dữ liệu
    try {
        // CẬP NHẬT: Thêm authorid và categoryid vào câu lệnh UPDATE
        $sql = 'UPDATE joke SET 
                    joketext = :joketext, 
                    authorid = :authorid, 
                    categoryid = :categoryid 
                WHERE id = :id';
        
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':joketext', $_POST['joketext']);
        $stmt->bindValue(':authorid', $_POST['authorid']); // Thêm authorid
        $stmt->bindValue(':categoryid', $_POST['categoryid']); // Thêm categoryid
        $stmt->bindValue(':id', $_POST['id']);
        $stmt->execute();
        
        header('location: jokes.php');
        exit();
    } catch (PDOException $e) {
        $title = 'Error editing joke';
        $output = 'Database error: ' . $e->getMessage();
        include __DIR__ . '/templates/layout.html.php';
        exit();
    }
} else {
    // THÊM KIỂM TRA ĐIỀU KIỆN TẠI ĐÂY
    if (!isset($_GET['id'])) {
        // Nếu không có ID, chuyển hướng người dùng
        header('location: jokes.php'); 
        exit();
    }
    
    // Xử lý GET: Lấy truyện cười để hiển thị form
    try {
        // 1. Lấy dữ liệu truyện cười cần chỉnh sửa
        $sql = 'SELECT * FROM joke WHERE id = :id';
        $stmt = $pdo->prepare($sql);
        // Dòng này (hoặc gần đó) là nơi lỗi đã xảy ra
        $stmt->bindValue(':id', $_GET['id']); 
        $stmt->execute();
        $joke = $stmt->fetch();

        // 2. Lấy danh sách Tác giả (Authors)
        $sqlAuthors = 'SELECT id, name FROM author';
        $authors = $pdo->query($sqlAuthors)->fetchAll();
        
        // 3. Lấy danh sách Thể loại (Categories)
        $sqlCategories = 'SELECT id, categoryName FROM category';
        $categories = $pdo->query($sqlCategories)->fetchAll();

        $title = 'Edit Joke';
        ob_start();
        // $joke, $authors, và $categories sẽ có sẵn trong template
        include __DIR__ . '/templates/editjoke.html.php'; 
        $output = ob_get_clean();
        include __DIR__ . '/templates/layout.html.php';
        
    } catch (PDOException $e) {
        $title = 'Error fetching joke data';
        $output = 'Database error: ' . $e->getMessage();
        include __DIR__ . '/templates/layout.html.php';
        exit();
    }
}
?>