<?php
header("Content-Type: text/html; charset=UTF-8");

require_once __DIR__ . "/src/data/db.php";
require_once __DIR__ . "/src/data/card.php";
require_once __DIR__ . "/src/data/navbar.php";
require_once __DIR__ . "/src/data/footer.php";
require_once __DIR__ . "/src/data/pages.php";

// Page state
$pageTitle = "Apsara Daily";
$categoryKey = $_GET["category"] ?? null;
$articleId = isset($_GET["article"]) ? intval($_GET["article"]) : null;
$searchQuery = isset($_GET["q"]) && is_scalar($_GET["q"]) ? trim((string) $_GET["q"]) : "";

// Data prepared for the page renderer.
$allNews = orderByDate($news);
$currentArticle = $articleId ? getNewsById($articleId) : null;
$currentCategoryItems = $categoryKey ? getNewsByCategory($categoryKey) : [];
$searchResults = $searchQuery !== "" ? searchNews($searchQuery) : [];
?>
<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Battambang:wght@400;700&family=Dangrek&family=Moul&family=Moulpali&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            --font-english: Arial, sans-serif;
            --font-body: "Khmer OS Battambang", Battambang, var(--font-english);
            --font-heading: Dangrek, var(--font-body);
            --font-brand: "Moul Light", Moulpali, Moul, var(--font-heading);
            font-family: var(--font-body);
        }

        .h1, .h2, .h3, .h4, .h5, .h6, .btn, .badge {
            font-family: var(--font-heading);
            font-weight: 400 !important;
            text-transform: none !important;
        }

        .navbar-brand, .footer-brand {
            font-family: var(--font-brand);
            font-weight: 400 !important;
            text-transform: none !important;
        }

        .category-heading {
            font-family: var(--font-brand);
            font-weight: 400 !important;
            text-transform: none !important;
        }

        .h1, .h2, .h3 {
            line-height: 1.45;
        }

        .english-headline {
            font-family: var(--font-english);
        }

        .navbar {
            position: sticky;
            top: 0;
            z-index: 1050;
        }

        .navbar .nav-link {
            align-items: center;
            color: #fff;
            display: flex;
            font-family: var(--font-brand);
            justify-content: center;
            line-height: 1;
            min-height: 2.5rem;
            padding-bottom: .35rem;
            padding-top: .55rem;
        }

        .navbar .nav-link:hover,
        .navbar .nav-link:focus {
            color: #fff;
        }

        .navbar-search {
            min-width: min(100%, 18rem);
        }

        .navbar-search .form-control {
            border-radius: 999px 0 0 999px;
            font-family: var(--font-body);
        }

        .navbar-search .btn {
            align-items: center;
            border-radius: 0 999px 999px 0;
            display: flex;
            justify-content: center;
            min-width: 2.75rem;
        }

        .article-hero-grid {
            display: grid;
            grid-template-columns: 1fr;
            width: 100%;
        }

        .article-hero-image {
            aspect-ratio: 16 / 9;
            display: block;
            height: 100%;
            object-fit: cover;
            width: 100%;
        }

        .card-body p {
            line-break: strict;
            margin-bottom: 1rem;
            word-break: normal;
            white-space: normal;
        }

        .news-card {
            transition: box-shadow .2s ease, transform .2s ease;
        }

        .news-card-image {
            transition: transform .3s ease;
        }

        .news-card:hover,
        .news-card:focus-within {
            box-shadow: 0 1rem 2rem rgba(0, 0, 0, .18) !important;
            transform: translateY(-.35rem);
        }

        .news-card:hover .news-card-image,
        .news-card:focus-within .news-card-image {
            transform: scale(1.04);
        }

        .article-body .article-category {
            font-family: var(--font-brand);
            font-weight: 400 !important;
            letter-spacing: 0;
            line-height: 1.5;
        }

        .article-body .article-title {
            font-family: var(--font-heading);
            font-weight: 400 !important;
            line-height: 1.55;
        }

        .article-body .article-paragraph {
            font-family: var(--font-body);
            font-size: 1.05rem;
            line-height: 1.9;
            margin-bottom: 1.25rem;
            overflow-wrap: break-word;
            word-break: keep-all;
        }

        .article-body .small {
            line-height: 1.7;
        }

        @media (min-width: 992px) {
            .article-hero-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .featured-side-grid {
                --bs-gutter-x: 0;
                --bs-gutter-y: 0;
                display: grid;
                gap: 1.5rem;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                grid-template-rows: repeat(2, minmax(0, 1fr));
                margin: 0;
            }

            .featured-compact-col {
                display: flex;
                min-height: 0;
                margin-top: 0;
                padding: 0;
                width: auto;
            }

            .news-card-compact {
                width: 100%;
            }

            .news-card-compact .ratio {
                --bs-aspect-ratio: 56.25%;
            }

            .news-card-compact .card-body {
                padding: 1.25rem !important;
            }

            .news-card-compact h3 {
                display: -webkit-box;
                margin-bottom: 0 !important;
                overflow: hidden;
                -webkit-box-orient: vertical;
                -webkit-line-clamp: 2;
            }
        }
    </style>
</head>
<body class="bg-light text-dark">
    <!-- category menu -->
    <?php renderNavbar($categories, $categoryKey, $articleId, $searchQuery); ?>

    <!-- Main page content -->
    <main>
        <?php renderPage($currentArticle, $categoryKey, $currentCategoryItems, $categories, $allNews, $searchQuery, $searchResults); ?>
    </main>

    <!-- Footer -->
    <?php renderFooter($categories); ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
