<?php
// TODO: Ortiz - Edit book: load one book, show it in a form, UPDATE with a prepared statement.

require_once __DIR__ . '/../config/db.php';

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);

$stmt = $pdo->prepare('SELECT * FROM books WHERE id = :id');
$stmt->execute([':id' => $id]);
$book = $stmt->fetch();

if (!$book) {
    http_response_code(404);
    exit('Book not found. <a href="list.php">Back to list</a>');
}

$catStmt = $pdo->prepare('SELECT id, name FROM categories ORDER BY name');
$catStmt->execute();
$categories = $catStmt->fetchAll();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title      = trim($_POST['title'] ?? '');
    $author     = trim($_POST['author'] ?? '');
    $isbn       = trim($_POST['isbn'] ?? '');
    $categoryId = (int)($_POST['category_id'] ?? 0);
    $year       = trim($_POST['year_published'] ?? '');
    $quantity   = trim($_POST['quantity'] ?? '');

    if ($title === '')  { $errors[] = 'Title is required.'; }
    if ($author === '') { $errors[] = 'Author is required.'; }
    if ($year !== '' && (!ctype_digit($year) || (int)$year < 1000 || (int)$year > (int)date('Y') + 1)) {
        $errors[] = 'Year published is not valid.';
    }
    if ($quantity === '' || !ctype_digit($quantity)) {
        $errors[] = 'Quantity must be a number, 0 or higher.';
    }

    $book['title']          = $title;
    $book['author']         = $author;
    $book['isbn']           = $isbn;
    $book['category_id']    = $categoryId;
    $book['year_published'] = $year;
    $book['quantity']       = $quantity;

    if (!$errors) {
        $update = $pdo->prepare(
            'UPDATE books
             SET title = :title, author = :author, isbn = :isbn,
                 category_id = :category_id, year_published = :year,
                 quantity = :quantity
             WHERE id = :id'
        );
        $update->execute([
            ':title'       => $title,
            ':author'      => $author,
            ':isbn'        => $isbn,
            ':category_id' => $categoryId > 0 ? $categoryId : null,
            ':year'        => $year !== '' ? (int)$year : null,
            ':quantity'    => (int)$quantity,
            ':id'          => $id,
        ]);
        header('Location: list.php?updated=1');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Book</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <h1>Edit Book</h1>

    <?php if ($errors): ?>
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" action="edit.php?id=<?= (int)$id ?>">
        <input type="hidden" name="id" value="<?= (int)$id ?>">

        <p>
            <label>Title<br>
            <input type="text" name="title" required
                   value="<?= htmlspecialchars($book['title']) ?>"></label>
        </p>
        <p>
            <label>Author<br>
            <input type="text" name="author" required
                   value="<?= htmlspecialchars($book['author']) ?>"></label>
        </p>
        <p>
            <label>ISBN<br>
            <input type="text" name="isbn"
                   value="<?= htmlspecialchars((string)$book['isbn']) ?>"></label>
        </p>
        <p>
            <label>Category<br>
            <select name="category_id">
                <option value="0">Uncategorized</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= (int)$cat['id'] ?>"
                        <?= (int)$book['category_id'] === (int)$cat['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select></label>
        </p>
        <p>
            <label>Year published<br>
            <input type="number" name="year_published" min="1000"
                   value="<?= htmlspecialchars((string)$book['year_published']) ?>"></label>
        </p>
        <p>
            <label>Quantity<br>
            <input type="number" name="quantity" min="0" required
                   value="<?= htmlspecialchars((string)$book['quantity']) ?>"></label>
        </p>

        <button type="submit">Save Changes</button>
        <a href="list.php">Cancel</a>
    </form>
</body>
</html>