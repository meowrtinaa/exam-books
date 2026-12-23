<?php
require __DIR__ . '/connect.php';

$errors = [];
$name = '';
$price = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $price = trim($_POST['price'] ?? '');

    if ($name === '' || mb_strlen($name) > 100) {
        $errors[] = 'Product name is required and must not exceed 100 characters.';
    }

    if ($price === '' || !is_numeric($price)) {
        $errors[] = 'Please enter a valid product price.';
    }

    if (!$errors) {

        $stmt = $pdo->prepare(
            'INSERT INTO BOOKS (BookName, BookPrice)
             VALUES (:name, :price)'
        );

        $stmt->execute([
            'name' => $name,
            'price' => $price
        ]);

        header('Location: book.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<body>

<h2>Add Product</h2>

<?php foreach ($errors as $error): ?>
    <p><?php echo htmlspecialchars($error); ?></p>
<?php endforeach; ?>

<a href="index.php">Go Back</a>

</body>
</html>

