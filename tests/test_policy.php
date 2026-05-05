<?php
declare(strict_types=1);
require __DIR__ . "/../src/Policy.php";

use Portfolio\Policy;
use Portfolio\Signal;

$signal_case_1 = new Signal(84, 89, 8, 23, 9);
assert(Policy::score($signal_case_1) === 163);
assert(Policy::classify($signal_case_1) === "review");
$signal_case_2 = new Signal(94, 91, 20, 15, 10);
assert(Policy::score($signal_case_2) === 194);
assert(Policy::classify($signal_case_2) === "accept");
$signal_case_3 = new Signal(98, 72, 12, 25, 10);
assert(Policy::score($signal_case_3) === 157);
assert(Policy::classify($signal_case_3) === "review");
