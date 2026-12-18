<?php
// TODO: Del Rosario - Add book: form (title, author, ISBN, category, year published, quantity)
// and an INSERT with a prepared statement. Validate input on the server.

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

    // Validate input
    if (
        empty(trim($title)) ||
        empty(trim($author)) ||
        empty(trim($isbn)) ||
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
            trim($title),
            trim($author),
            trim($isbn),
            $category_id,
            $year_published,
            $quantity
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
