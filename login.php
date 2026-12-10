<?php
session_start();
require_once 'includes/config.php';

// Kui kasutaja on juba sisse loginud, suuname ta haldusesse
if (isset($_SESSION['kasutaja'])) {
    header("Location: admin/index.php");
    exit;
}

$viga = '';
$email = '';

// Küpsisest salvestatud e-post (Jäta mind meelde)
$email = $_COOKIE['remember_email'] ?? '';
$jata_meelde = isset($_COOKIE['remember_email']);

// Kas POST päring on tehtud
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Võta kasutaja sisestatud e-post ja parool
    $email = trim($_POST['email'] ?? '');
    $parool = $_POST['parool'] ?? '';
    $jata_meelde = !empty($_POST['remember']);

    if ($email === '' || $parool === '') {
        $viga = 'Sisesta e-post ja parool.';
    } else {
        // Kontrolli, kas kasutaja on olemas andmebaasis
        $stmt = $conn->prepare("SELECT id, nimi, email, parool, roll FROM tootajad WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $tootaja = $result->fetch_assoc();

        // Kontrolli, kas parool vastab andmebaasis olevale räsile
        if ($tootaja && password_verify($parool, $tootaja['parool'])) {

            // Jäta mind meelde: e-post küpsisesse 30 päevaks, muidu küpsis kustutatakse
            if ($jata_meelde) {
                setcookie("remember_email", $email, time() + (60 * 60 * 24 * 30), "/");
            } else {
                setcookie("remember_email", "", time() - 3600, "/");
            }

            // Salvestame kasutaja andmed sessiooni
            session_regenerate_id(true);
            $_SESSION['kasutaja'] = [
                'id' => $tootaja['id'],
                'nimi' => $tootaja['nimi'],
                'roll' => $tootaja['roll']
            ];

            // Suuname kasutaja admin paneeli
            header("Location: admin/index.php");
            exit;
        } else {
            $viga = 'Vale e-posti aadress või parool.';
        }
    }
}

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

                            <?php if ($viga !== '') { ?>
                                <div class="alert alert-danger"><?= e($viga) ?></div>
                            <?php } ?>

                            <form action="login.php" method="post">
                                <div class="mb-3">
                                    <label for="email" class="form-label fw-semibold">E-post</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fa-regular fa-envelope"></i></span>
                                        <input type="email" id="email" name="email" class="form-control" placeholder="Sinu e-post" value="<?= e($email) ?>" required>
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
                                        <input class="form-check-input" type="checkbox" id="remember" name="remember" value="1"<?= $jata_meelde ? ' checked' : '' ?>>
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
