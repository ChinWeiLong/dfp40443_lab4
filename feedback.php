<?php
require_once __DIR__ . '/security.php';

$errors = [];
$success = false;
$name = trim((string) filter_input(INPUT_POST, 'name'));
$emailInput = trim((string) filter_input(INPUT_POST, 'email'));
$email = filter_var($emailInput, FILTER_VALIDATE_EMAIL);
$rating = filter_input(INPUT_POST, 'rating', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1, 'max_range' => 5],
]);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isValidToken((string) filter_input(INPUT_POST, 'token'))) {
        http_response_code(403);
        exit('Permintaan tidak sah.');
    }
    if ($name === '' || mb_strlen($name) > 50) {
        $errors[] = 'Isi nama (tidak melebihi 50 aksara).';
    }
    if ($email === false) {
        $errors[] = 'Isi alamat email yang sah.';
    }
    if (!is_int($rating)) {
        $errors[] = 'Beri penilaian dari 1 hingga 5.';
    }
    if (!isCorrectCaptcha(trim((string) filter_input(INPUT_POST, 'captcha')))) {
        $errors[] = 'Jawapan CAPTCHA salah.';
    }
    $success = $errors === [];
}
?>
<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maklum Balas Kursus</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white text-center py-3">
                        <h4 class="mb-0">Maklum Balas Kursus</h4>
                    </div>
                    <div class="card-body p-4">

                        <?php if ($success): ?>
                            <div class="alert alert-success mb-3" role="alert">
                                <p class="mb-0">
                                    Terima kasih, <strong><?= escape($name) ?></strong> (<?= escape($email) ?>)<br>
                                    Penilaian anda: <span class="badge bg-success"><?= $rating ?> / 5</span>
                                </p>
                            </div>
                            <a href="feedback.php" class="btn btn-outline-primary w-100">Hantar Maklum Balas Lain</a>

                        <?php else: ?>
                            <?php if (!empty($errors)): ?>
                                <div class="alert alert-danger" role="alert">
                                    <ul class="mb-0 ps-3">
                                        <?php foreach ($errors as $error): ?>
                                            <li><?= escape($error) ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            <?php endif; ?>

                            <form method="post">
                                <input type="hidden" name="token" value="<?= csrfToken() ?>">

                                <div class="mb-3">
                                    <label for="name" class="form-label fw-semibold">Nama <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="name" name="name"
                                        placeholder="Masukkan nama anda" value="<?= escape($name) ?>">
                                </div>

                                <div class="mb-3">
                                    <label for="email" class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="email" name="email"
                                        placeholder="contoh@email.com" value="<?= escape($emailInput) ?>">
                                </div>

                                <div class="mb-3">
                                    <label for="rating" class="form-label fw-semibold">Penilaian (1-5) <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="rating" name="rating"
                                        placeholder="1 hingga 5" value="<?= escape((string) $rating) ?>">
                                </div>

                                <div class="mb-4">
                                    <label for="captcha" class="form-label fw-semibold">
                                        Berapakah <span class="badge bg-secondary fs-6"><?= newCaptcha() ?></span> ? <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control" id="captcha" name="captcha"
                                        placeholder="Masukkan jawapan">
                                </div>

                                <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">Hantar</button>
                            </form>
                        <?php endif; ?>

                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>