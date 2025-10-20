<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $title ?? 'Encuesta de Violencia de Género' ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="https://js.pusher.com/8.4.0/pusher.min.js"></script>
</head>
<body class="bg-light">
  <nav class="navbar navbar-dark bg-primary mb-4">
    <div class="container">
      <a class="navbar-brand" href="<?= base_url('/') ?>">Encuesta Nacional</a>
      <a class="btn btn-light" href="<?= base_url('dashboard') ?>">Ver Dashboard</a>
    </div>
  </nav>

  <main class="container mb-5">
    <?= $this->renderSection('content') ?>
  </main>
</body>
</html>
