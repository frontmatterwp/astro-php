<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10404 {
public static function f10404($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l0 = __f32(__fdiv($l0, $l1));
do {
do {
do {
do {
do {
$t0 = $l2 & 255;
if ($t0 === 0) { break 1; } elseif ($t0 === 1) { break 2; } elseif ($t0 === 2) { break 3; } elseif ($t0 === 3) { break 4; } else { break 1; }
} while (false);
$t1 = C11697::f11697($l0);
$l0 = $t1;
break 4;
} while (false);
$l0 = ceil($l0);
break 3;
} while (false);
$l0 = floor($l0);
break 2;
} while (false);
$l0 = __ftrunc($l0);
} while (false);
return __f32($l1 * $l0);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
