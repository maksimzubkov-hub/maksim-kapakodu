<?php
require_once 'includes/config.php';

$lehe_pealkiri = 'Logi sisse';
require_once 'includes/header.php';
?>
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

<?php require_once 'includes/footer.php'; ?>
