<?php
/**
 * Categories table.
 * Owner: Rhyvac Lawrence B. Hassan (Frontend / UI Developer)
 *
 * VARIABLES
 *   $categories  array  rows with keys: id, name
 */
require_once __DIR__ . '/helpers.php';

$total = count($categories);
?>
<?php if ($total === 0): ?>
  <div class="panel empty">
    <h2>No categories yet</h2>
    <p>Add your first category using the form above.</p>
  </div>
<?php else: ?>
  <div class="panel table-wrap">
    <table class="table">
      <caption><?= $total ?> <?= $total === 1 ? 'category' : 'categories' ?></caption>
      <thead>
        <tr>
          <th scope="col" class="col-num">ID</th>
          <th scope="col">Name</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($categories as $row): ?>
          <tr>
            <td data-label="ID" class="col-num"><?= (int) $row['id'] ?></td>
            <td data-label="Name"><?= e($row['name']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>
