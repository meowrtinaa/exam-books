<?php
require 'connect.php';

// Insert new book
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = $_POST['title'];
    $pages = $_POST['pages'];

    $sql = "INSERT INTO exam_books (Title, Pages)
            VALUES (:title, :pages)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':title' => $title,
        ':pages' => $pages
    ]);

    header("Location: index.php");
    exit();
}

// Read all books
$sql = "SELECT * FROM exam_books";
$stmt = $pdo->query($sql);
$books = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Exam Books</title>

    <style>
        .card {
            border: 1px blue;
            padding: 15px;
            margin: 10px;
            width: 100px;
        }
    </style>
</head>

<body>

    <h1>Exam Books</h1>

    <form method="POST">

        <label>Title:</label>
        <input type="text" name="title" required>

        <br><br>

        <label>Pages:</label>
        <input type="number" name="pages" required>

        <br><br>

        <button type="submit">Add Book</button>

    </form>

    <h2>All Books</h2>

    <?php foreach ($books as $book): ?>

        <div class="card">

            <p>BookID:
                <?php echo htmlspecialchars($book['BookID']); ?>
            </p>

            <p>Title:
                <?php echo htmlspecialchars($book['Title