<?php
require __DIR__ . '/connect.php';

$stmt = $pdo->query("SELECT * FROM PRODUCTS");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>BOOKS</title>
</head>
<body>

<h1>All Books</h1>

<a href="index.php">Add New Book</a>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Book Name</th>
    <th>Price</th>
</tr>

<?php foreach ($products as $product): ?>
<tr>
    <td><?php echo htmlspecialchars($product['BookID']); ?></td>
    <td><?php echo htmlspecialchars($product['BookName']); ?></td>
    <td><?php echo htmlspecialchars($product['BookPrice']); ?></td>
    <td>
        <a href="edit.php?id=<?php echo $product['BookID']; ?>">Edit</a>

        <form action="delete.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $product['ProductID']; ?>">
            <button type="submit">Delete</button>
        </form>
    </td>
</tr>
<?php endforeach; ?>

</table>

</body>
</html>

