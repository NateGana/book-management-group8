<?php
// TODO: Ortiz - List books: table of all books from the database.
// Also add search by title or author and a filter by category (prepared statements only).

require_once __DIR__ . '/../config/db.php';

$stmt = $pdo->prepare(
    'SELECT b.id, b.title, b.author, b.isbn, c.name AS category,
            b.year_published, b.quantity
     FROM books b
     LEFT JOIN categories c ON b.category_id = c.id
     ORDER BY b.created_at DESC, b.id DESC'
);
$stmt->execute();
$books = $stmt->fetchAll();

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

    <?php // --- Part 2: table (commit 2) --- ?>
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
            <?php // --- Part 3: empty state (commit 3) --- ?>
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