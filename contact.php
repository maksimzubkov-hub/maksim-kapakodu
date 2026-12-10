<?php
require_once 'includes/config.php';

$leivapuru = [['Kontakt', null]];
$lehe_pealkiri = 'Kontakt';
require_once 'includes/header.php';
?>
<?php require_once 'includes/breadcrumbs.php'; ?>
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

<?php require_once 'includes/footer.php'; ?>
