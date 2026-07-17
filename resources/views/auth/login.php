<?php
use App\Core\Session;
$successMsg = Session::flash('success');
$errorMsg = Session::flash('error');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Portal Kepegawaian</title>
    <!-- Local Bootstrap 4.1.3 CSS -->
    <link href="/assets/bootstrap-4.1.3-dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Custom Style -->
    <link href="/assets/css/custom.css?v=1.0.2" rel="stylesheet">
</head>
<body class="login-body">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-sm-10 col-md-8 col-lg-6 col-xl-5">
                <div class="card login-card p-4 fade-in">
                    <div class="card-body">
                        <!-- Brand / Header -->
                        <div class="text-center mb-4">
                            <div class="d-inline-flex align-items-center justify-content-center bg-primary-light text-primary rounded-circle mb-3" style="width: 60px; height: 60px;">
                                <i class="fa-solid fa-building-user fs-3"></i>
                            </div>
                            <h4 class="fw-bold mb-1">Portal Kepegawaian</h4>
                            <p class="text-muted small">Silakan masuk dengan akun Admin Anda</p>
                        </div>

                        <!-- Feedback Alerts -->
                        <?php if ($successMsg): ?>
                            <div class="alert alert-success border-0 small py-2 mb-3" role="alert">
                                <i class="fa-solid fa-circle-check mr-2"></i> <?php echo esc($successMsg); ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($errorMsg): ?>
                            <div class="alert alert-danger border-0 small py-2 mb-3" role="alert">
                                <i class="fa-solid fa-circle-xmark mr-2"></i> <?php echo esc($errorMsg); ?>
                            </div>
                        <?php endif; ?>

                        <!-- Form -->
                        <form action="/login" method="POST">
                            <div class="mb-3">
                                <label for="username" class="form-label small fw-semibold">Username</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="fa-regular fa-user"></i></span>
                                    <input type="text" class="form-control form-control-custom border-start-0 ps-0" id="username" name="username" value="<?php echo old('username'); ?>" placeholder="Masukkan username" required autofocus>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label for="password" class="form-label small fw-semibold">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="fa-solid fa-lock"></i></span>
                                    <input type="password" class="form-control form-control-custom border-start-0 ps-0" id="password" name="password" placeholder="Masukkan password" required>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary-custom w-100 py-2.5 fw-semibold mb-2">
                                <i class="fa-solid fa-right-to-bracket mr-2"></i> MASUK
                            </button>
                        </form>

                        <div class="text-center mt-3 border-top pt-3">
                            <p class="text-muted small mb-0">Hanya akun dengan peran <strong>Admin</strong> yang diperkenankan mengakses sistem ini.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- jQuery and Local Bootstrap 4.1.3 JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="/assets/bootstrap-4.1.3-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
