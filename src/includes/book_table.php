<?php
/**
 * Books table with Edit / Delete actions.
 * Owner: Rhyvac Lawrence B. Hassan (Frontend / UI Developer)
 *
 * VARIABLES
 *   $books  array  rows with keys:
 *                  id, title, author, isbn, category (or category_name),
 *                  year_published, quantity
 *                  (the category name comes from a JOIN: c.name AS category)
 *
 * LINKS / FORMS GENERATED
 *   Edit   -> GET  /books/edit.php?id=<id>
 *   Delete -> POST /books/delete.php   (field: id) with a confirmation prompt
 */
require_once __DIR__ . '/helpers.php';

$total = count($books);
?>
<?php if ($total === 0): ?>
  <div class="panel empty">
    <h2>No books found</h2>
    <p>Try a different search, or add a new book to the library.</p>
    <a class="btn" href="/books/add.php">Add book</a>
  </div>
<?php else: ?>
  <div class="panel table-wrap">
    <table class="table">
      <caption><?= $total ?> <?= $total === 1 ? 'book' : 'books' ?></caption>
      <thead>
        <tr>
          <th scope="col">Title</th>
          <th scope="col">Author</th>
          <th scope="col">ISBN</th>
          <th scope="col">Category</th>
          <th scope="col" class="col-num">Year</th>
          <th scope="col" class="col-num">Qty</th>
          <th scope="col" class="col-actions">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($books as $row): ?>
          <tr>
            <td data-label="Title"><span class="book-title"><?= e($row['title']) ?></span></td>
            <td data-label="Author"><?= e($row['author']) ?></td>
            <td data-label="ISBN"><span class="isbn"><?= e($row['isbn']) ?></span></td>
            <td data-label="Category"><span class="badge"><?= e($row['category_name'] ?? $row['category'] ?? 'Uncategorized') ?></span></td>
            <td data-label="Year" class="col-num"><?= e($row['year_published']) ?></td>
            <td data-label="Qty" class="col-num">
              <?php if ((int) $row['quantity'] === 0): ?>
                <span class="badge badge-warn">Out of stock</span>
              <?php else: ?>
                <?= (int) $row['quantity'] ?>
              <?php endif; ?>
            </td>
            <td class="col-actions">
              <a class="btn btn-secondary btn-sm" href="/books/edit.php?id=<?= (int) $row['id'] ?>"
                 aria-label="Edit <?= e($row['title']) ?>">Edit</a>
              <form class="inline-form" method="post" action="/books/delete.php"
                    data-confirm="Delete &quot;<?= e($row['title']) ?>&quot;? This cannot be undone.">
                <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                <button class="btn btn-danger btn-sm" type="submit"
                        aria-label="Delete <?= e($row['title']) ?>">Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>
