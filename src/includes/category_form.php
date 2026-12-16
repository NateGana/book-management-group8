<?php
/**
 * Add-category form.
 * Owner: Rhyvac Lawrence B. Hassan (Frontend / UI Developer)
 *
 * VARIABLES
 *   $action  string  (optional) default '/categories/index.php'
 *   $errors  array   (optional) ['name' => 'message']
 *   $old     array   (optional) ['name' => 'previous value']
 *
 * FIELD POSTED: name
 */
require_once __DIR__ . '/helpers.php';

$action = $action ?? '/categories/index.php';
$errors = $errors ?? [];
$old    = $old    ?? [];
$hasErr = isset($errors['name']);
?>
<form class="panel panel-pad" method="post" action="<?= e($action) ?>" data-validate-form novalidate>
  <div class="field">
    <label for="name">Category name <span class="req" aria-hidden="true">*</span></label>
    <input class="input" type="text" id="name" name="name" required minlength="2" maxlength="100"
           value="<?= e($old['name'] ?? '') ?>" autocomplete="off"
           aria-invalid="<?= $hasErr ? 'true' : 'false' ?>" aria-describedby="name-error">
    <p class="field-error" id="name-error"<?= $hasErr ? '' : ' hidden' ?>><?= $hasErr ? e($errors['name']) : '' ?></p>
  </div>
  <div class="form-actions">
    <button class="btn" type="submit">Add category</button>
  </div>
</form>
