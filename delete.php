<?php
require __DIR__ . '/connect.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = $_POST['id'] ?? '';

    if ($id === '' || !ctype_digit((string)$id)) {
        $errors[] = 'Invalid book ID.';
    }

    if (!$errors) {

        $stmt = $pdo->prepare(
            'DELETE FROM Books WHERE bookID = :id'
        );

        $stmt->execute(['id' => $id]);

        header('Location: book.php');
        exit;
    }
}

?>

<!DOCTYPE html>
<html>
<body>

<?php foreach ($errors as $error): ?>
    <p><?php echo htmlspecialchars($error); ?></p>
<?php endforeach; ?>

<a href="book.php">Go Back</a>

</body>
</html>