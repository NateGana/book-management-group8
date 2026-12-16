<?php
$pageTitle = 'Book Management System';
$activeNav = 'home';
require __DIR__ . '/includes/header.php';
?>
<div class="page-head">
  <div>
    <h1>Book Management System</h1>
    <p>Keep a record of every book in the library.</p>
  </div>
</div>

<div class="panel">
  <ul class="action-list">
    <li><a href="/books/list.php"><strong>View books</strong><span>Browse, search and filter the catalog.</span></a></li>
    <li><a href="/books/add.php"><strong>Add a book</strong><span>Record a new title with its ISBN, category and quantity.</span></a></li>
    <li><a href="/categories/index.php"><strong>Manage categories</strong><span>Create and review the categories used to group books.</span></a></li>
  </ul>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
