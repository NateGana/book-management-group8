<?php

require_once __DIR__ . '/../config/db.php';

/**
 * Add a new category to the database.
 *
 * Parameters:
 * $name - Category name
 *
 * Returns:
 * success - true or false
 * message - Result message
 */
function addCategory($name)
{
    global $pdo;

    $name = trim($name);

    if ($name === '' || mb_strlen($name) < 2 || mb_strlen($name) > 100) {
        return [
            'success' => false,
            'message' => 'Category name must be 2 to 100 characters.'
        ];
    }

    try {
        // The name column is UNIQUE, so check first to give a clear message.
        $check = $pdo->prepare('SELECT id FROM categories WHERE name = ?');
        $check->execute([$name]);

        if ($check->fetch()) {
            return [
                'success' => false,
                'message' => 'This category already exists.'
            ];
        }

        $stmt = $pdo->prepare('INSERT INTO categories (name) VALUES (?)');
        $stmt->execute([$name]);

        return [
            'success' => true,
            'message' => 'Category added successfully.'
        ];

    } catch (PDOException $e) {
        error_log($e->getMessage());

        return [
            'success' => false,
            'message' => 'Failed to add category.'
        ];
    }
}

/**
 * Get all categories, sorted by name.
 *
 * Returns an array of rows with keys: id, name
 */
function getCategories()
{
    global $pdo;

    try {
        $stmt = $pdo->prepare('SELECT id, name FROM categories ORDER BY name');
        $stmt->execute();

        return $stmt->fetchAll();

    } catch (PDOException $e) {
        error_log($e->getMessage());

        return [];
    }
}

// ---------------------------------------------------------------------------
// Page (layout, form and table partials by Hassan). It only runs when this
// file is opened in the browser, so other files can still require this file.
// ---------------------------------------------------------------------------
if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === realpath(__FILE__)) {

    $errors = [];   // keyed by field name
    $old    = [];   // what the user typed (shown again if there is an error)

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $old = ['name' => trim($_POST['name'] ?? '')];

        $result = addCategory($old['name']);

        if ($result['success']) {
            header('Location: index.php?added=1');
            exit;
        }

        $errors['name'] = $result['message'];
    }

    $categories = getCategories();

    $pageTitle = 'Categories';
    $activeNav = 'categories';
    $action    = 'index.php';
    require __DIR__ . '/../includes/header.php';
    ?>
    <div class="page-head">
      <div>
        <h1>Categories</h1>
        <p>Add a category and see all categories.</p>
      </div>
    </div>
    <?php
    if (isset($_GET['added'])) {
        ui_alert('success', 'Category added successfully.');
    }

    require __DIR__ . '/../includes/category_form.php';    // uses $action, $errors, $old
    require __DIR__ . '/../includes/category_table.php';   // uses $categories
    require __DIR__ . '/../includes/footer.php';
}