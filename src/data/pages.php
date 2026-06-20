<?php

function renderArticlePage($article) {
    $paragraphs = preg_split("/\R+/u", trim($article["content"]));
    $heroImages = array_slice(array_filter($article["image"]), 0, 2);
    $bodyImages = array_slice(array_filter($article["image"]), 2);
    ?>
    <!-- Article hero -->
    <section class="page-hero article-hero-images bg-dark">
        <div class="article-hero-grid">
            <?php foreach ($heroImages as $image): ?>
                <img class="article-hero-image" src="<?= e($image) ?>" alt="">
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Article body -->
    <section class="container py-5">
        <div class="row justify-content-center g-4">
            <article class="col-12 col-lg-10">
                <div>
                    <div class="card-body article-body p-4 p-lg-5">
                        <!-- Article header -->
                        <div class="border-bottom border-2 border-success pb-4 mb-4">
                            <p class="article-category text-danger fs-2 mb-2"><?= e($article["category"]) ?></p>
                                <div class="border-bottom border-2 border-success mb-3"></div>
                                <h2 class="article-title h3 mb-3">
                                    <?= headlineText($article["title"]) ?>
                                </h2>
                            <div class="d-flex flex-wrap gap-3 text-secondary small">
                                <span><?= e(formatKhmerDate($article["date"])) ?></span>
                                <?php if (!empty($article["source"])): ?>
                                    <span><?= e($article["source"]) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <!-- Article paragraphs -->
                        <?php foreach ($paragraphs as $index => $paragraph): ?>
                            <?php if (trim($paragraph) === "") continue; ?>
                            <p class="article-paragraph"><?= e($paragraph) ?></p>
                            <?php $bodyImageIndex = intdiv($index + 1, 2) - 1; ?>
                            <?php if (($index + 1) % 2 === 0 && isset($bodyImages[$bodyImageIndex])): ?>
                                <img class="img-fluid rounded-4 shadow-sm my-3" src="<?= e($bodyImages[$bodyImageIndex]) ?>" alt="">
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            </article>
        </div>
    </section>
    <?php
}

// FeaturedCard
function renderFeaturedCardGrid($items) {
    $displayItems = array_slice($items, 0, 5);
?>
    <div class="row g-4">
        <?php renderCard($displayItems[0], "wide"); ?>
        <?php $sideItems = array_slice($displayItems, 1, 4); ?>
        <?php if (!empty($sideItems)): ?>
            <div class="col-12 col-lg-6">
                <div class="row g-4 h-100 featured-side-grid">
                    <?php foreach ($sideItems as $item) renderCard($item, "compact"); ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
    <?php
}

// Category page
function renderCategoryPage($items) {
    $items = array_slice($items, 0, 5);
    ?>
    <section class="container py-5">
        <?php if (empty($items)): ?>
            <div class="alert alert-secondary text-center py-5 rounded-4">No stories available in this category.</div>
        <?php else: ?>
            <?php renderFeaturedCardGrid($items); ?>
        <?php endif; ?>
    </section>
    <?php
}

// Search page
function renderSearchPage($query, $items) {
    ?>
    <section class="container py-5">
        <div class="border-bottom border-2 border-success pb-3 mb-4">
            <!-- <h2 class="category-heading text-danger fs-2 mb-1">លទ្ធផល​ស្វែងរក</h2> -->
            <p class="text-secondary mb-0"><?= e(count($items)) ?> លទ្ធផល​សម្រាប់<?= count($items) === 1 ? "" : "" ?> "<?= e($query) ?>"</p>
        </div>

        <?php if (empty($items)): ?>
            <div class="alert alert-secondary text-center py-5 rounded-4">មិនមាន​នៅ​ក្នុង​ការ​ស្វែងរក​</div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($items as $item) renderCard($item); ?>
            </div>
        <?php endif; ?>
    </section>
    <?php
}

// Home page
function renderHomePage($categories, $allNews) {
    ?>
    <?php foreach ($categories as $key => $label): ?>
        <?php if ($key === "home") continue; ?>
        <?php $items = array_slice(getNewsByCategory($key), 0, 5); ?>
        <?php if (empty($items)) continue; ?>
        <!-- Home category -->
        <section class="container py-5">
            <div class="border-bottom border-2 border-success pb-3 d-flex justify-content-between align-items-center mb-4">
                <h2 class="category-heading text-danger fs-2 mb-0"><?= e($label) ?></h2>
                <a class="btn btn-outline-danger rounded-pill px-4"
                href="?category=<?= e($key) ?>">មើលទាំងអស់</a>
            </div>
            <?php renderFeaturedCardGrid($items); ?>
        </section>
    <?php endforeach; ?>
    <?php
}

// Page router
function renderPage($article, $categoryKey, $categoryItems, $categories, $allNews, $searchQuery = "", $searchResults = []) {

    if ($searchQuery !== "") {
        renderSearchPage($searchQuery, $searchResults);
    } elseif ($article) {
        renderArticlePage($article);
    } elseif ($categoryKey) {
        renderCategoryPage($categoryItems);
    } else {
        renderHomePage($categories, $allNews);
    }
}

?>
