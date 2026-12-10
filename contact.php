<?php
require_once 'includes/config.php';

?>
<!doctype html>
<html lang="et">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kontakt | Maksim Käpakodu</title>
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
                    <li class="nav-item"><a class="nav-link active" aria-current="page" href="contact.php"><i class="fa-solid fa-envelope me-1"></i><strong>Kontakt</strong></a></li>
                    </ul>
                    <a href="login.php" class="btn btn-outline-success me-2"><i class="fa-regular fa-user me-1"></i> Logi sisse</a>
                    <a href="contact.php" class="btn btn-success">Anneta <i class="fa-solid fa-heart-circle-check"></i></a>
                </div>
            </div>
        </nav>
    </header>
    <!-- Header section end -->

    <main>
        <div class="container">
            <nav aria-label="breadcrumb" class="mt-3">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Avaleht</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Kontakt</li>
                </ol>
            </nav>
        </div>
        <!-- Contact -->
        <div class="container py-5">
            <div class="mb-5">
                <h1 class="fw-bold display-4">Kontakt</h1>
                <p class="fs-5 text-muted">Võta meiega ühendust - vastame hea meelega kõikidele küsimustele.</p>
            </div>

            <div class="row g-4">
            <!-- Contact information -->
            <div class="col-lg-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body p-4">
                        <h2 class="fw-bold mb-4">Meie kontaktandmed</h2>
                        <div class="d-flex mb-4">
                            <i class="fa-solid fa-location-dot text-success fa-2x me-3 mt-1"></i>
                            <div>
                                <h3 class="h5 fw-bold mb-1">Aadress</h3>
                                <p class="mb-0">Varjupaiga tee 1<br>Viljandi 71001</p>
                            </div>
                        </div>
                        <div class="d-flex mb-4">
                            <i class="fa-solid fa-phone text-success fa-2x me-3 mt-1"></i>
                            <div>
                                <h3 class="h5 fw-bold mb-1">Telefon</h3>
                                <p class="mb-0">+372 5555 1234</p>
                            </div>
                        </div>
                        <div class="d-flex mb-4">
                            <i class="fa-regular fa-envelope text-success fa-2x me-3 mt-1"></i>
                            <div>
                                <h3 class="h5 fw-bold mb-1">E-post</h3>
                                <p class="mb-0">info@kapakodu.ee</p>
                            </div>
                        </div>
                        <div class="d-flex mb-4">
                            <i class="fa-regular fa-clock text-success fa-2x me-3 mt-1"></i>
                            <div>
                                <h3 class="h5 fw-bold mb-1">Lahtiolekuajad</h3>
                                <p class="mb-0">E-P 10:00-18:00</p>
                            </div>
                        </div>
                        <h3 class="h5 fw-bold mb-3"><i class="fa-solid fa-share-nodes text-success me-2"></i>Jälgi meid</h3>
                        <div class="d-flex gap-3">
                            <a href="#" class="text-decoration-none" aria-label="Facebook"><i class="fa-brands fa-facebook fa-3x text-primary"></i></a>
                            <a href="#" class="text-decoration-none" aria-label="Instagram"><i class="fa-brands fa-instagram fa-3x text-danger"></i></a>
                            <a href="#" class="text-decoration-none" aria-label="YouTube"><i class="fa-brands fa-youtube fa-3x text-danger"></i></a>
                        </div>
                    </div>
                </div>
            </div>

                <!-- Contact form -->
                <div class="col-lg-8">
                    <div class="card shadow-sm border-0">
                        <div class="card-body p-4">
                            <h2 class="fw-bold mb-4">Kirjuta meile</h2>
                            <form action="contact.php" method="post">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="nimi" class="form-label fw-semibold">Sinu nimi</label>
                                        <input type="text" id="nimi" name="nimi" class="form-control" placeholder="Sinu nimi" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="email" class="form-label fw-semibold">E-post</label>
                                        <input type="email" id="email" name="email" class="form-control" placeholder="Sinu e-post" required>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="teema" class="form-label fw-semibold">Teema</label>
                                    <select id="teema" name="teema" class="form-select" required>
                                        <option value="">Vali teema</option>
                                    <option>Looma adopteerimine</option>
                                    <option>Vabatahtlik töö</option>
                                    <option>Annetamine</option>
                                    <option>Üldine küsimus</option>
                                    </select>
                                </div>
                                <div class="mb-4">
                                    <label for="sonum" class="form-label fw-semibold">Sõnum</label>
                                    <textarea id="sonum" name="sonum" class="form-control" rows="5" placeholder="Kirjuta oma sõnum siia..." required></textarea>
                                </div>
                                <button type="submit" class="btn btn-success px-4"><i class="fa-regular fa-paper-plane me-2"></i>Saada sõnum</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Contact end -->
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
