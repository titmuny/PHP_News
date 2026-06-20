<?php

function renderFooter($categories) {
    ?>
    <footer class="bg-dark text-white mt-5 shadow-lg">
        <div class="container py-5">
            <div class="row g-4 align-items-start">
                <div class="col-lg-5">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <img class="rounded-3 object-fit-contain" src="assets/apsara-logo.png" alt="" width="64" height="64">
                        <div>
                            <h2 class="footer-brand h4 mb-1">អប្សរា​ ដេលី</h2>
                            <p class="text-white-50 mb-0">ព័ត៌មានថ្មីៗ ទាន់ហេតុការណ៍</p>
                        </div>
                    </div>
                    <div class="text-white-50 small">
                        <div class="mb-2">
                            <i class="bi bi-telephone"></i> +855 (0) 12 345 678
                        </div>
                        <div class="mb-2">
                            <i class="bi bi-envelope"></i> <a href="mailto:info@apsaradaily.com" class="text-white-50 text-decoration-none">info@apsaradaily.com</a>
                        </div>
                        <div>
                            <i class="bi bi-geo-alt"></i> Phnom Penh, Cambodia
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-lg-3 ms-auto">
                    <h3 class="h6 text-warning">មាតិកាព័ត៌មាន</h3>
                    <div class="d-grid gap-2">
                        <?php foreach ($categories as $key => $label): ?>
                            <?php if ($key === "home") continue; ?>
                            <a class="link-light link-opacity-50-hover text-decoration-none" href="?category=<?= e($key) ?>"><?= e($label) ?></a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <?php
}

?>
