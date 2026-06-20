<?php

function renderNavbar($categories, $categoryKey, $articleId, $searchQuery = "") {
    ?>
    <!-- Header navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-danger sticky-top shadow">
        <div class="container">
            <!-- home -->
            <a class="navbar-brand d-flex align-items-center gap-3" href="./">
                <img class="rounded-3 object-fit-contain" src="assets/apsara-logo.png" alt="" width="64" height="64">
                <span>
                    អប្សរា​ ដេលី
                </span>
            </a>

            <!-- Mobile toggle -->
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Category links -->
            <div class="collapse navbar-collapse align-items-lg-center" id="mainNavbar">
                <ul class="navbar-nav mx-lg-auto my-3 my-lg-0 gap-2 align-items-lg-center text-center">
                    <li class="nav-item">
                        <a class="nav-link rounded-pill px-3 <?= !$categoryKey && !$articleId ? "active bg-warning text-dark" : "" ?>" href="./">ទំព័រដើម</a>
                    </li>
                    <?php foreach ($categories as $key => $label): ?>
                        <?php if ($key === "home") continue; ?>
                        <li class="nav-item">
                            <a class="nav-link rounded-pill px-3 <?= $categoryKey === $key ? "active bg-warning text-dark" : "" ?>" href="?category=<?= e($key) ?>"><?= e($label) ?></a>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <form class="navbar-search d-flex" role="search" method="get" action="./">
                    <div class="input-group">
                        <input class="form-control" type="search" name="q" value="<?= e($searchQuery) ?>" placeholder="ស្វែងរក​ព័ត៌មាន..." aria-label="Search news">
                        <button class="btn btn-warning text-dark" type="submit" aria-label="Search">
                            <i class="bi bi-search" aria-hidden="true"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </nav>
    <?php
}

?>
