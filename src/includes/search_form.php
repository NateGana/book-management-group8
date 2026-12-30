<?php
/**
 * Search + category filter bar for the book list.
 * Owner: Rhyvac Lawrence B. Hassan (Frontend / UI Developer)
 *
 * VARIABLES
 *   $categories  array   rows with keys: id, name
 *   $search      string  (optional) current search text
 *   $categoryId  string  (optional) currently selected category id
 *
 * GET PARAMETERS SENT: search, category   (target: /books/list.php)
 */
require_once __DIR__ . '/helpers.php';

$search     = $search ?? '';
$categoryId = (string) ($categoryId ?? '');
?>
<form class="panel toolbar" method="get" action="/books/list.php" role="search">
  <div class="field">
    <label for="search">Search by title or author</label>
    <input class="input" type="search" id="search" name="search" value="<?= e($search) ?>"
           placeholder="e.g. Clean Code or Robert Martin" maxlength="100">
  </div>

  <div class="field">
    <label for="filter_category">Category</label>
    <select class="select" id="filter_category" name="category">
      <option value="">All categories</option>
      <?php foreach ($categories as $category): ?>
        <option value="<?= e($category['id']) ?>"<?= $categoryId === (string) $category['id'] ? ' selected' : '' ?>>
          <?= e($category['name']) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>

  <div class="btn-row">
    <button class="btn" type="submit">Search</button>
    <a class="btn btn-secondary" href="/books/list.php">Clear</a>
  </div>
</form>
