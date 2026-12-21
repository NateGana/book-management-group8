<?php
// List books with search and category filter (Ortiz).
// Only the page layout below was changed by Hassan: it uses includes/ (layout, search bar, table).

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

// --- Page (layout and partials by Hassan) ---
$pageTitle = 'Books';
$activeNav = 'books';
require __DIR__ . '/../includes/header.php';
?>
<div class="page-head">
  <div>
    <h1>Books</h1>
    <p>Search, filter and manage the catalog.</p>
  </div>
  <a class="btn" href="/books/add.php">Add book</a>
</div>

<?php
if ($added)   { ui_alert('success', 'Book added successfully.'); }
if ($updated) { ui_alert('success', 'Book updated successfully.'); }
if ($deleted) { ui_alert('success', 'Book deleted.'); }

require __DIR__ . '/../includes/search_form.php';   // uses $search, $categoryId, $categories
require __DIR__ . '/../includes/book_table.php';    // uses $books
require __DIR__ . '/../includes/footer.php';
