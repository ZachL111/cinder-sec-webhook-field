<?php
declare(strict_types=1);
require __DIR__ . "/../src/DomainReview.php";

use Portfolio\DomainReview;
use Portfolio\DomainReviewLens;

$item = new DomainReview(49, 24, 10, 46);
assert(DomainReviewLens::score($item) === 138);
assert(DomainReviewLens::lane($item) === "watch");
