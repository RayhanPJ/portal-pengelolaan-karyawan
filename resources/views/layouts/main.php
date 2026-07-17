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
    <title><?php echo isset($title) ? esc($title) . ' - Portal Kepegawaian' : 'Portal Kepegawaian'; ?></title>
    
    <!-- Local Bootstrap 4.1.3 CSS -->
    <link href="/assets/bootstrap-4.1.3-dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome 6 Icons CDN -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Custom Style -->
    <link href="/assets/css/custom.css?v=1.0.2" rel="stylesheet">
</head>
<body>
    <div class="d-flex" id="wrapper">
        <!-- Sidebar Component -->
        <?php require __DIR__ . '/sidebar.php'; ?>

        <!-- Page Content Wrapper -->
        <div id="page-content-wrapper" class="w-100 d-flex flex-column" style="min-height: 100vh;">
            <!-- Header/Navbar Component -->
            <?php require __DIR__ . '/header.php'; ?>

            <!-- Main Content Container -->
            <main class="container-fluid p-4 flex-grow-1 fade-in">
                <!-- Flash Notification Banner -->
                <?php if ($successMsg): ?>
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4 py-3" role="alert">
                        <div class="d-flex align-items-center">
                            <i class="fa-solid fa-circle-check fs-5 mr-3"></i>
                            <div><?php echo esc($successMsg); ?></div>
                        </div>
                        <button type="button" class="close bg-transparent border-0" data-dismiss="alert" aria-label="Close" style="position: absolute; right: 1rem; top: 1rem;">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                <?php endif; ?>

                <?php if ($errorMsg): ?>
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4 py-3" role="alert">
                        <div class="d-flex align-items-center">
                            <i class="fa-solid fa-circle-xmark fs-5 mr-3"></i>
                            <div><?php echo esc($errorMsg); ?></div>
                        </div>
                        <button type="button" class="close bg-transparent border-0" data-dismiss="alert" aria-label="Close" style="position: absolute; right: 1rem; top: 1rem;">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                <?php endif; ?>

                <!-- Dynamic Page Content -->
                <?php echo $content; ?>
            </main>

            <!-- Footer Component -->
            <?php require __DIR__ . '/footer.php'; ?>
        </div>
    </div>

    <!-- jQuery and Local Bootstrap 4.1.3 JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="/assets/bootstrap-4.1.3-dist/js/bootstrap.bundle.min.js"></script>
    <!-- Simple Sidebar Toggle Script -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const toggleBtn = document.getElementById("menu-toggle");
            if (toggleBtn) {
                toggleBtn.addEventListener("click", function (e) {
                    e.preventDefault();
                    document.getElementById("wrapper").classList.toggle("toggled");
                });
            }
        });
    </script>
</body>
</html>
