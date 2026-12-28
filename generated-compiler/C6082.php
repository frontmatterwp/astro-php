<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6082 {
public static function f6082($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l2 = 0;
$l2 = 1;
do {
do {
$t0 = (($l0 & 255) === 1);
if ($t0) { break 1; }
$l2 = $l1;
do {
do {
do {
$t1 = $l1 & 255;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 4; } elseif ($t1 === 2) { break 2; } else { break 1; }
} while (false);
$t2 = $l0 & 255;
if ($t2) { break 2; }
break 4;
} while (false);
$t3 = $l0 & 255;
if ($t3) { break 3; }
} while (false);
$l2 = 0;
} while (false);
$s0 = $l2;
return $s0;
} while (false);
return 2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
