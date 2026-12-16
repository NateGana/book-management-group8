<?php
/**
 * Shared page layout (top half): <head>, sidebar navigation, <main> opening.
 * Owner: Rhyvac Lawrence B. Hassan (Frontend / UI Developer)
 *
 * HOW TO USE IN A PAGE
 * --------------------
 *   <?php
 *   $pageTitle = 'Books';        // shown in the browser tab
 *   $activeNav = 'books';        // home | books | add-book | categories
 *   require __DIR__ . '/../includes/header.php';
 *   ?>
 *   ... page content ...
 *   <?php require __DIR__ . '/../includes/footer.php'; ?>
 */
require_once __DIR__ . '/helpers.php';

$siteName  = 'Book Management System';
$pageTitle = $pageTitle ?? $siteName;
$activeNav = $activeNav ?? '';

// One place to change navigation links if a teammate renames a page.
$navLinks = [
    'home'       => ['label' => 'Home',       'href' => '/index.php'],
    'books'      => ['label' => 'Books',      'href' => '/books/list.php'],
    'add-book'   => ['label' => 'Add book',   'href' => '/books/add.php'],
    'categories' => ['label' => 'Categories', 'href' => '/categories/index.php'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> | <?= e($siteName) ?></title>
  <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<a class="skip-link" href="#main">Skip to main content</a>
<div class="app">
  <aside class="sidebar">
    <a class="brand" href="/index.php">
      <span class="brand-name">Book Management</span>
      <span class="brand-sub">Library records</span>
    </a>
    <nav aria-label="Main">
      <ul class="nav">
        <?php foreach ($navLinks as $key => $link): ?>
          <li>
            <a href="<?= e($link['href']) ?>"<?= $key === $activeNav ? ' aria-current="page"' : '' ?>><?= e($link['label']) ?></a>
          </li>
        <?php endforeach; ?>
      </ul>
    </nav>
    <p class="sidebar-foot">ITP Laboratory &middot; Group 8</p>
  </aside>

  <main class="main" id="main" tabindex="-1">
    <div class="container">
