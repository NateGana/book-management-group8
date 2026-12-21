<?php
// TODO: Ortiz - List books: table of all books from the database.
// Also add search by title or author and a filter by category (prepared statements only).

require_once __DIR__ . '/../config/db.php';

$search     = trim($_GET['search'] ?? '');
$categoryId = (int)($_GET['category'] ?? 0);

$sql = 'SELECT b.id, b.title, b.author, b.isbn, c.name AS category,
               b.year_published, b.quantity
        FROM books b
        LEFT JOIN categories c ON b.category_id = c.id';
$where  = [];
$params = [];

if ($search !== '') {
    $where[] = '(b.title LIKE :search_title OR b.author LIKE :search_author)';
    $params[':search_title']  = '%' . $search . '%';
    $params[':search_author'] = '%' . $search . '%';
}
if ($categoryId > 0) {
    $where[] = 'b.category_id = :category_id';
    $params[':category_id'] = $categoryId;
}
if ($where) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}
$sql .= ' ORDER BY b.created_at DESC, b.id DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$books = $stmt->fetchAll();

$catStmt = $pdo->prepare('SELECT id, name FROM categories ORDER BY name');
$catStmt->execute();
$categories = $catStmt->fetchAll();

$updated = isset($_GET['updated']);
$deleted = isset($_GET['deleted']);
$added   = isset($_GET['added']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Books</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <h1>Book List</h1>
    <p><a href="add.php">+ Add Book</a> | <a href="../categories/index.php">Categories</a></p>

    <?php if ($added): ?><p>Book added.</p><?php endif; ?>
    <?php if ($updated): ?><p>Book updated.</p><?php endif; ?>
    <?php if ($deleted): ?><p>Book deleted.</p><?php endif; ?>

    <form method="get" action="list.php">
        <input type="text" name="search" placeholder="Search title or author"
               value="<?= htmlspecialchars($search) ?>">
        <select name="category">
            <option value="0">All categories</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= (int)$cat['id'] ?>"
                    <?= $categoryId === (int)$cat['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($cat['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Search</button>
        <a href="list.php">Reset</a>
    </form>

    <table border="1" cellpadding="6">
        <thead>
            <tr>
                <th>Title</th>
                <th>Author</th>
                <th>ISBN</th>
                <th>Category</th>
                <th>Year</th>
                <th>Qty</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($books)): ?>
                <tr><td colspan="7">No books found.</td></tr>
            <?php endif; ?>

            <?php foreach ($books as $book): ?>
                <tr>
                    <td><?= htmlspecialchars($book['title']) ?></td>
                    <td><?= htmlspecialchars($book['author']) ?></td>
                    <td><?= htmlspecialchars($book['isbn']) ?></td>
                    <td><?= htmlspecialchars($book['category'] ?? 'Uncategorized') ?></td>
                    <td><?= htmlspecialchars((string)$book['year_published']) ?></td>
                    <td><?= (int)$book['quantity'] ?></td>
                    <td>
                        <a href="edit.php?id=<?= (int)$book['id'] ?>">Edit</a> |
                        <a href="delete.php?id=<?= (int)$book['id'] ?>"
                           onclick="return confirm('Delete this book?');">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>