<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $this->renderSection('title', true) ?: 'Employee Management' ?></title>
    <!-- Bootstrap 5 CDN (optional, remove if using custom CSS) -->
    <link href="https://jsdelivr.net" rel="stylesheet">
</head>
<body>

    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <h5>Employee Management System</h5>
        </div>
    </nav>

    <main class="container">
        <?= $this->renderSection('content') ?>
    </main>

    <script src="https://jsdelivr.net"></script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
