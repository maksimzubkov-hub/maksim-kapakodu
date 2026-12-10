<?php
require_once 'includes/config.php';

?>
<!doctype html>
<html lang="et">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Logi sisse | Maksim Käpakodu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <!-- Header section -->
    <header class="container">
        <nav class="navbar navbar-expand-lg">
            <div class="container-fluid">
                <a class="navbar-brand" href="index.php"><img src="assets/images/logo_big.svg" alt="Maksim Käpakodu" width="140"></a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#peamenuu"
                    aria-controls="peamenuu" aria-expanded="false" aria-label="Ava menüü">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="peamenuu">
                    <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="index.php"><i class="fa-solid fa-house me-1"></i><strong>Avaleht</strong></a></li>
                    <li class="nav-item"><a class="nav-link" href="all_animals.php"><i class="fa-solid fa-paw me-1"></i><strong>Kõik loomad</strong></a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php"><i class="fa-solid fa-envelope me-1"></i><strong>Kontakt</strong></a></li>
                    </ul>
                    <a href="login.php" class="btn btn-outline-success me-2"><i class="fa-regular fa-user me-1"></i> Logi sisse</a>
                    <a href="contact.php" class="btn btn-success">Anneta <i class="fa-solid fa-heart-circle-check"></i></a>
                </div>
            </div>
        </nav>
    </header>
    <!-- Header section end -->

    <main>
        <!-- Login -->
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-5">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-5">
                            <div class="text-center mb-4">
                                <img src="assets/images/logo_icon.svg" alt="Käpakodu logo" width="80">
                                <h1 class="fw-bold mt-3">Logi sisse</h1>
                                <p class="text-muted">Varjupaiga töötajate sisselogimine.</p>
                            </div>

                            <form action="login.php" method="post">
                                <div class="mb-3">
                                    <label for="email" class="form-label fw-semibold">E-post</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fa-regular fa-envelope"></i></span>
                                        <input type="email" id="email" name="email" class="form-control" placeholder="Sinu e-post" required>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="parool" class="form-label fw-semibold">Parool</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                                        <input type="password" id="parool" name="parool" class="form-control" placeholder="Sinu parool" required>
                                        <button class="btn btn-outline-secondary" type="button" id="naitaParool" aria-label="Näita parooli"><i class="fa-regular fa-eye"></i></button>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="remember" name="remember" value="1">
                                        <label class="form-check-label" for="remember">Jäta mind meelde</label>
                                    </div>
                                    <a href="contact.php" class="text-success text-decoration-none">Unustasid parooli?</a>
                                </div>

                                <div class="d-grid">
                                    <button type="submit" class="btn btn-success">Logi sisse</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Login end -->

        <script>
            document.getElementById('naitaParool').addEventListener('click', function () {
                const parool = document.getElementById('parool');
                parool.type = parool.type === 'password' ? 'text' : 'password';
            });
        </script>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-top mt-5">
        <div class="container py-5">
            <div class="row gy-4">
                <div class="col-lg-3">
                    <img src="assets/images/logo_big.svg" alt="Maksim Käpakodu" height="50">
                    <p class="mt-3">Aitame koduta ja hätta sattunud loomi ning leiame neile armastavad kodud.</p>
                    <div class="d-flex gap-3 mt-4">
                        <a href="#" class="btn btn-outline-secondary rounded-circle" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#" class="btn btn-outline-secondary rounded-circle" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                        <a href="contact.php" class="btn btn-outline-secondary rounded-circle" aria-label="E-post"><i class="fa-regular fa-envelope"></i></a>
                    </div>
                </div>

                <div class="col-lg-3">
                    <h2 class="h5 fw-bold mb-3">Kiirlingid</h2>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="index.php" class="text-decoration-none text-dark">Avaleht</a></li>
                        <li class="mb-2"><a href="all_animals.php" class="text-decoration-none text-dark">Kõik loomad</a></li>
                        <li class="mb-2"><a href="contact.php" class="text-decoration-none text-dark">Kontakt</a></li>
                        <li><a href="login.php" class="text-decoration-none text-dark">Logi sisse</a></li>
                    </ul>
                </div>

                <div class="col-lg-3">
                    <h2 class="h5 fw-bold mb-3">Kontakt</h2>
                    <p><i class="fa-solid fa-location-dot me-2"></i>Varjupaiga tee 1, Viljandi 71001</p>
                    <p><i class="fa-solid fa-phone me-2"></i>+372 5555 1234</p>
                    <p><i class="fa-regular fa-envelope me-2"></i>info@kapakodu.ee</p>
                    <p><i class="fa-regular fa-clock me-2"></i>E-P 10:00-18:00</p>
                </div>

                <div class="col-lg-3">
                    <h2 class="h5 fw-bold mb-3">Toeta meid</h2>
                    <p>Sinu annetus aitab meil pakkuda loomadele paremat elu.</p>
                    <a href="contact.php" class="btn btn-success px-4">Anneta</a>
                </div>
            </div>

            <hr class="my-4">

            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <small>&copy; 2026 Maksim Käpakodu. Kõik õigused kaitstud.</small>
                <div>
                    <a href="#" class="text-decoration-none text-muted me-3">Küpsiste eelistused</a>
                    <a href="#" class="text-decoration-none text-muted">Privaatsuspoliitika</a>
                </div>
            </div>
        </div>
    </footer>
    <!-- Footer end -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>
