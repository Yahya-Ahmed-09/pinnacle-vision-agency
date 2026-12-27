<?php
require_once __DIR__ . '/includes/functions.php';

http_response_code(404);
$page = ['title' => 'Page not found — ' . site('name'), 'description' => ''];
require __DIR__ . '/includes/header.php';
?>
<section class="section page-intro">
    <div class="container">
        <p class="label muted">(404) Not found</p>
        <h1 class="display">This page left the internet.</h1>
<?php partial('button', ['href' => 'index.php', 'label' => 'Back to home']) ?>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php' ?>
