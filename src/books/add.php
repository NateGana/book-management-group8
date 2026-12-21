<?php

require_once __DIR__ . '/../config/db.php';

/**
 * Add a new book to the database.
 *
 * Parameters:
 * $title           - Book title
 * $author          - Book author
 * $isbn            - Book ISBN
 * $category_id     - Book category ID
 * $year_published  - Year the book was published
 * $quantity        - Number of available copies
 *
 * Returns:
 * success - true or false
 * message - Result message
 * book_id - ID of the inserted book (if successful)
 */

function addBook(
    $title,
    $author,
    $isbn,
    $category_id,
    $year_published,
    $quantity
) {
    global $pdo;

    // Clean input
    $title = trim($title);
    $author = trim($author);
    $isbn = trim($isbn);

    // Validate input
    if (
        $title === '' ||
        $author === '' ||
        $isbn === '' ||
        !is_numeric($category_id) ||
        !is_numeric($year_published) ||
        !is_numeric($quantity) ||
        $category_id <= 0 ||
        $year_published < 1000 ||
        $year_published > date('Y') ||
        $quantity < 0
    ) {
        return [
            'success' => false,
            'message' => 'Invalid book information.'
        ];
    }

    try {
        $sql = "INSERT INTO books
                (title, author, isbn, category_id, year_published, quantity)
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            $title,
            $author,
            $isbn,
            (int) $category_id,
            (int) $year_published,
            (int) $quantity
        ]);

        return [
            'success' => true,
            'message' => 'Book added successfully.',
            'book_id' => $pdo->lastInsertId()
        ];

    } catch (PDOException $e) {
        error_log($e->getMessage());

        return [
            'success' => false,
            'message' => 'Failed to add book.'
        ];
    }
}

// ---------------------------------------------------------------------------
// Page (layout and form by Hassan). It only runs when this file is opened in
// the browser, so other files can still require this file to use addBook().
// ---------------------------------------------------------------------------
if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === realpath(__FILE__)) {

    $catStmt = $pdo->prepare('SELECT id, name FROM categories ORDER BY name');
    $catStmt->execute();
    $categories = $catStmt->fetchAll();

    $book   = [];   // what the user typed (shown again if there is an error)
    $errors = [];   // keyed by field name

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $book = [
            'title'          => trim($_POST['title'] ?? ''),
            'author'         => trim($_POST['author'] ?? ''),
            'isbn'           => trim($_POST['isbn'] ?? ''),
            'category_id'    => trim($_POST['category_id'] ?? ''),
            'year_published' => trim($_POST['year_published'] ?? ''),
            'quantity'       => trim($_POST['quantity'] ?? ''),
        ];

        if ($book['title'] === '')  { $errors['title']  = 'Title is required.'; }
        if ($book['author'] === '') { $errors['author'] = 'Author is required.'; }
        if ($book['isbn'] === '') {
            $errors['isbn'] = 'ISBN is required.';
        } elseif (!preg_match('/^(\d{9}[\dX]|\d{13})$/i', preg_replace('/[\s-]/', '', $book['isbn']))) {
            $errors['isbn'] = 'ISBN must have 10 or 13 digits.';
        }
        if (filter_var($book['category_id'], FILTER_VALIDATE_INT) === false || (int)$book['category_id'] <= 0) {
            $errors['category_id'] = 'Select a category.';
        }
        if (!ctype_digit($book['year_published'])
            || (int)$book['year_published'] < 1000
            || (int)$book['year_published'] > (int)date('Y')) {
            $errors['year_published'] = 'Year published must be between 1000 and ' . date('Y') . '.';
        }
        if (!ctype_digit($book['quantity'])) {
            $errors['quantity'] = 'Quantity must be a number, 0 or higher.';
        }

        // The ISBN column is UNIQUE, so check it first to give a clear message.
        if (!isset($errors['isbn'])) {
            $dup = $pdo->prepare('SELECT id FROM books WHERE isbn = :isbn');
            $dup->execute([':isbn' => $book['isbn']]);
            if ($dup->fetch()) {
                $errors['isbn'] = 'A book with this ISBN already exists.';
            }
        }

        if (!$errors) {
            $result = addBook(
                $book['title'],
                $book['author'],
                $book['isbn'],
                $book['category_id'],
                $book['year_published'],
                $book['quantity']
            );
            if ($result['success']) {
                header('Location: list.php?added=1');
                exit;
            }
            $errors['form'] = $result['message'];
        }
    }

    $pageTitle   = 'Add book';
    $activeNav   = 'add-book';
    $action      = 'add.php';
    $submitLabel = 'Add book';
    require __DIR__ . '/../includes/header.php';
    ?>
    <div class="page-head">
      <div>
        <h1>Add book</h1>
        <p>Fields marked * are required.</p>
      </div>
    </div>
    <?php
    require __DIR__ . '/../includes/book_form.php';   // uses $book, $categories, $errors, $action, $submitLabel
    require __DIR__ . '/../includes/footer.php';
}
