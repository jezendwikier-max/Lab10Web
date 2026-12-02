<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aplikasi Modular PHP OOP</title>
    <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
</head>
<body>
<div class="container">
    <header>
        <h1>Aplikasi Modular PHP OOP</h1>
        <p>CRUD dengan class library, template, dan router</p>
    </header>
    <div class="layout">
    <?php include __DIR__ . '/sidebar.php'; ?>
    <main>
        <?php tampilkanFlash(); ?>
