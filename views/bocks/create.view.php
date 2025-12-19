<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adaugă Carte - Bocks</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.4/font/bootstrap-icons.css">
</head>

<body class="bg-light">
    <?php include __DIR__ . "/../components/nav.view.php"; ?>

    <section class="py-5">
        <div class="container-lg">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h4 class="card-title mb-4">Adaugă o carte</h4>

                            <?php if (!empty($errors)): ?>
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        <?php foreach ($errors as $e): ?>
                                            <li><?php echo htmlspecialchars($e); ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            <?php endif; ?>

                            <form action="/bocks" method="post">
                                <div class="mb-3">
                                    <label class="form-label">Titlu</label>
                                    <input name="title" class="form-control" value="<?php echo htmlspecialchars($old['title'] ?? ''); ?>">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Autor</label>
                                    <input name="author" class="form-control" value="<?php echo htmlspecialchars($old['author'] ?? ''); ?>">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Anul publicării</label>
                                    <input name="year" class="form-control" value="<?php echo htmlspecialchars($old['year'] ?? ''); ?>">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Descriere</label>
                                    <textarea name="description" class="form-control" rows="4"><?php echo htmlspecialchars($old['description'] ?? ''); ?></textarea>
                                </div>

                                <div class="d-flex justify-content-between">
                                    <a href="/bocks" class="btn btn-outline-secondary">Anulează</a>
                                    <button class="btn btn-danger">Salvează cartea</button>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include __DIR__ . "/../components/footer.view.php"; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>