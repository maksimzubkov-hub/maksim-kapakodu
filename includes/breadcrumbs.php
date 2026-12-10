<?php
// Leivapuru: leht määrab enne seda faili massiivi $leivapuru = [['Nimi', 'link.php'], ['Praegune leht', null]]
$leivapuru = $leivapuru ?? [];
?>
<div class="container">
    <nav aria-label="breadcrumb" class="mt-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Avaleht</a></li>
            <?php foreach ($leivapuru as $osa) { ?>
                <?php if ($osa[1] !== null) { ?>
                    <li class="breadcrumb-item"><a href="<?= e($osa[1]) ?>" class="text-decoration-none"><?= e($osa[0]) ?></a></li>
                <?php } else { ?>
                    <li class="breadcrumb-item active" aria-current="page"><?= e($osa[0]) ?></li>
                <?php } ?>
            <?php } ?>
        </ol>
    </nav>
</div>
