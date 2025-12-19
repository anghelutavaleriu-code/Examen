<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem de Management al Flotei - Acasă</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.4/font/bootstrap-icons.css">
</head>

<body class="bg-light">
    <?php include __DIR__ . "/../components/nav.view.php"; ?>
    
    <!-- Page Header -->
    <section class="py-5">
        <div class="container-lg text-center">
            <h2 class="display-6 fw-bold mb-3">Lista Bocks</h2>
            <p class="text-muted mb-4">Gestionați și vizualizați elemente tematice Bocks.</p>
        </div>
    </section>

    <!-- Listing -->
    <section class="py-4">
        <div class="container-lg">
            <div class="table-responsive">
                <?php if(!empty($bocks)): ?>
                    <table class="table table-striped table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Titlu</th>
                                <th scope="col">Autor</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($bocks as $i => $b): ?>
                                <tr>
                                    <th scope="row"><?php echo $i + 1; ?></th>
                                    <td><?php echo htmlspecialchars($b['title'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($b['author'] ?? 'N/A'); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="alert alert-info">Nu există cărți de afișat în baza de date.</div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include __DIR__ . "/../components/footer.view.php"; ?>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>