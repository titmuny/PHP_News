<?php

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}

function headlineText($value, $number_of_character = null) {
    $text = (string) $value;
    if ($number_of_character !== null && mb_strlen($text, "UTF-8") > $number_of_character) {
        $text = mb_substr($text, 0, $number_of_character, "UTF-8") . "...";
    }

    $parts = preg_split(
        "/([A-Za-z0-9][A-Za-z0-9.,:&+%()\\/-]*(?:\\s+[A-Za-z0-9][A-Za-z0-9.,:&+%()\\/-]*)*)/u",
        $text,
        -1,
        PREG_SPLIT_DELIM_CAPTURE
    );

    $output = "";
    foreach ($parts as $part) {
        if ($part === "") {
            continue;
        }

        if (preg_match("/^[A-Za-z0-9]/u", $part)) {
            $output .= '<span class="english-headline">' . e($part) . '</span>';
        } else {
            $output .= e($part);
        }
    }

    return $output;
}

// Card renderer
function renderCard($item, $variant = "") {
    
    if ($variant === "wide") {
        $columnClass = "col-12 col-lg-6 featured-wide-col";
    } elseif ($variant === "compact") {
        $columnClass = "col-12 col-sm-6 featured-compact-col";
    } else {
        $columnClass = "col-12 col-sm-6 col-lg-3";
    }

    $cardClass = "card news-card h-100 border-0 overflow-hidden rounded-4 shadow";
    if ($variant !== "") {
        $cardClass .= " news-card-" . $variant;
    }
    ?>
    <!-- News card -->
    <div class="<?= $columnClass ?>">
        <article class="<?= $cardClass ?>">
            <a class="text-decoration-none text-dark h-100 d-flex flex-column" href="?article=<?= intval($item["id"]) ?>" aria-label="<?= e($item["title"]) ?>">
                <!-- Card image -->
                <div class="ratio ratio-4x3 bg-dark">
                    <img class="news-card-image w-100 h-100 object-fit-cover" src="<?= e($item["image"][0]) ?>" alt="">
                </div>
                <div class="card-body d-flex flex-column p-4">
                    <!-- Card metadata -->
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 small text-secondary">
                        <span class="badge rounded-pill text-bg-success py-1"><?= e($item["category"]) ?></span>
                        <span><?= e(formatKhmerDate($item["date"])) ?></span>
                    </div>
                    <h3 class="h6 lh-base mb-3"><?= headlineText($item["title"], $variant === "wide" ? 135 : 95) ?></h3>
                    <?php if ($variant === "wide"): ?>
                        <p class="text-secondary small mb-3"><?= truncate($item["content"], 145) ?></p>
                    <?php endif; ?>
                </div>
            </a>
        </article>
    </div>
    <?php
}

?>
