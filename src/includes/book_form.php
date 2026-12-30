<?php
/**
 * Reusable book form (used by books/add.php AND books/edit.php).
 * Owner: Rhyvac Lawrence B. Hassan (Frontend / UI Developer)
 *
 * VARIABLES THE PAGE MUST SET BEFORE INCLUDING
 *   $action       string  form target, e.g. '/books/add.php'
 *   $submitLabel  string  e.g. 'Add book' or 'Save changes'
 *   $categories   array   rows with keys: id, name
 *   $book         array   (optional) existing values; keys match DB columns:
 *                         id, title, author, isbn, category_id,
 *                         year_published, quantity
 *   $errors       array   (optional) server-side errors: ['title' => 'message'];
 *                         the key 'form' is shown as a general message
 *
 * FIELD NAMES POSTED:
 *   title, author, isbn, category_id, year_published, quantity (+ id on edit)
 */
require_once __DIR__ . '/helpers.php';

$book    = $book    ?? [];
$errors  = $errors  ?? [];
$maxYear = (int) date('Y');
$isEdit  = !empty($book['id']);

/** Small closure: attributes that wire a field to its error message. */
$aria = static function (string $name) use ($errors): string {
    $invalid = isset($errors[$name]) ? 'true' : 'false';
    return 'aria-invalid="' . $invalid . '" aria-describedby="' . $name . '-error"';
};
$err = static function (string $name) use ($errors): string {
    $has = isset($errors[$name]);
    return '<p class="field-error" id="' . $name . '-error"' . ($has ? '' : ' hidden') . '>'
         . ($has ? e($errors[$name]) : '') . '</p>';
};
?>
<?php if (!empty($errors)): ?>
  <div class="error-summary" role="alert" tabindex="-1">
    <h2>Please fix the following</h2>
    <ul>
      <?php foreach ($errors as $field => $message): ?>
        <?php if ($field === 'form'): ?>
          <li><?= e($message) ?></li>
        <?php else: ?>
          <li><a href="#<?= e($field) ?>"><?= e($message) ?></a></li>
        <?php endif; ?>
      <?php endforeach; ?>
    </ul>
  </div>
<?php else: ?>
  <div class="error-summary" role="alert" tabindex="-1" hidden></div>
<?php endif; ?>

<form class="panel panel-pad" method="post" action="<?= e($action) ?>" data-validate-form novalidate>
  <?php if ($isEdit): ?>
    <input type="hidden" name="id" value="<?= e($book['id']) ?>">
  <?php endif; ?>

  <div class="form-grid">
    <div class="field field-wide">
      <label for="title">Title <span class="req" aria-hidden="true">*</span></label>
      <input class="input" type="text" id="title" name="title" required maxlength="255"
             value="<?= e($book['title'] ?? '') ?>" autocomplete="off" <?= $aria('title') ?>>
      <?= $err('title') ?>
    </div>

    <div class="field">
      <label for="author">Author <span class="req" aria-hidden="true">*</span></label>
      <input class="input" type="text" id="author" name="author" required maxlength="150"
             value="<?= e($book['author'] ?? '') ?>" autocomplete="off" <?= $aria('author') ?>>
      <?= $err('author') ?>
    </div>

    <div class="field">
      <label for="isbn">ISBN <span class="req" aria-hidden="true">*</span></label>
      <input class="input" type="text" id="isbn" name="isbn" required maxlength="20"
             data-rule="isbn" inputmode="text" placeholder="978-0-13-468599-1"
             value="<?= e($book['isbn'] ?? '') ?>" autocomplete="off" <?= $aria('isbn') ?>>
      <p class="hint">10 or 13 digits. Hyphens and spaces are allowed.</p>
      <?= $err('isbn') ?>
    </div>

    <div class="field">
      <label for="category_id">Category <span class="req" aria-hidden="true">*</span></label>
      <select class="select" id="category_id" name="category_id" required <?= $aria('category_id') ?>>
        <option value="">Select a category</option>
        <?php foreach ($categories as $category): ?>
          <option value="<?= e($category['id']) ?>"
            <?= (string) ($book['category_id'] ?? '') === (string) $category['id'] ? 'selected' : '' ?>>
            <?= e($category['name']) ?>
          </option>
        <?php endforeach; ?>
      </select>
      <?php if (empty($categories)): ?>
        <p class="hint">No categories yet. <a href="/categories/index.php">Add a category</a> first.</p>
      <?php endif; ?>
      <?= $err('category_id') ?>
    </div>

    <div class="field">
      <label for="year_published">Year published <span class="req" aria-hidden="true">*</span></label>
      <input class="input" type="number" id="year_published" name="year_published" required
             min="1000" max="<?= $maxYear ?>" step="1" inputmode="numeric"
             value="<?= e($book['year_published'] ?? '') ?>" <?= $aria('year_published') ?>>
      <?= $err('year_published') ?>
    </div>

    <div class="field">
      <label for="quantity">Quantity <span class="req" aria-hidden="true">*</span></label>
      <input class="input" type="number" id="quantity" name="quantity" required
             min="0" max="9999" step="1" inputmode="numeric"
             value="<?= e($book['quantity'] ?? '') ?>" <?= $aria('quantity') ?>>
      <p class="hint">Copies available in the library.</p>
      <?= $err('quantity') ?>
    </div>
  </div>

  <div class="form-actions">
    <button class="btn" type="submit"><?= e($submitLabel) ?></button>
    <a class="btn btn-secondary" href="/books/list.php">Cancel</a>
  </div>
</form>
