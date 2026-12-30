<?php
// Edit book (Ortiz): load one book, UPDATE with a prepared statement.
// The page layout and the form come from includes/ (Hassan).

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

// Errors are keyed by field name so the form can show each one next to its field.
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title      = trim($_POST['title'] ?? '');
    $author     = trim($_POST['author'] ?? '');
    $isbn       = trim($_POST['isbn'] ?? '');
    $categoryId = (int)($_POST['category_id'] ?? 0);
    $year       = trim($_POST['year_published'] ?? '');
    $quantity   = trim($_POST['quantity'] ?? '');

    if ($title === '')  { $errors['title']  = 'Title is required.'; }
    if ($author === '') { $errors['author'] = 'Author is required.'; }
    if ($isbn === '') {
        $errors['isbn'] = 'ISBN is required.';
    } elseif (!preg_match('/^(\d{9}[\dX]|\d{13})$/i', preg_replace('/[\s-]/', '', $isbn))) {
        $errors['isbn'] = 'ISBN must have 10 or 13 digits.';
    }
    if ($categoryId <= 0) { $errors['category_id'] = 'Select a category.'; }
    if ($year === '') {
        $errors['year_published'] = 'Year published is required.';
    } elseif (!ctype_digit($year) || (int)$year < 1000 || (int)$year > (int)date('Y') + 1) {
        $errors['year_published'] = 'Year published is not valid.';
    }
    if ($quantity === '' || !ctype_digit($quantity)) {
        $errors['quantity'] = 'Quantity must be a number, 0 or higher.';
    }

    // Another book must not already use this ISBN (the column is UNIQUE).
    if (!isset($errors['isbn'])) {
        $dup = $pdo->prepare('SELECT id FROM books WHERE isbn = :isbn AND id <> :id');
        $dup->execute([':isbn' => $isbn, ':id' => $id]);
        if ($dup->fetch()) {
            $errors['isbn'] = 'Another book already has this ISBN.';
        }
    }

    // Show what the user typed again if something is wrong.
    $book['title']          = $title;
    $book['author']         = $author;
    $book['isbn']           = $isbn;
    $book['category_id']    = $categoryId;
    $book['year_published'] = $year;
    $book['quantity']       = $quantity;

    if (!$errors) {
        try {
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
                ':category_id' => $categoryId,
                ':year'        => (int)$year,
                ':quantity'    => (int)$quantity,
                ':id'          => $id,
            ]);
            header('Location: list.php?updated=1');
            exit;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $errors['form'] = 'The changes could not be saved. Please try again.';
        }
    }
}

// --- Page (layout and form by Hassan) ---
$pageTitle   = 'Edit book';
$activeNav   = 'books';
$action      = 'edit.php?id=' . $id;
$submitLabel = 'Save changes';
require __DIR__ . '/../includes/header.php';
?>
<div class="page-head">
  <div>
    <h1>Edit book</h1>
    <p>Fields marked * are required.</p>
  </div>
</div>
<?php
require __DIR__ . '/../includes/book_form.php';   // uses $book, $categories, $errors, $action, $submitLabel
require __DIR__ . '/../includes/footer.php';
