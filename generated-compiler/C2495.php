<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2495 {
public static function f2495($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l2 = 2;
do {
do {
do {
do {
do {
$t0 = $l0 + 20; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1 === 0) { break 5; } elseif ($t1 === 1) { break 1; } elseif ($t1 === 2) { break 2; } elseif ($t1 === 3) { break 1; } elseif ($t1 === 4) { break 3; } elseif ($t1 === 5) { break 4; } elseif ($t1 === 6) { break 2; } else { break 5; }
} while (false);
$t2 = C2496::f2496(($l0 + 8) & 0xFFFFFFFF, $l1);
$s0 = ((__shru64(506375690766123522, (((($t2 & 255) << (3 & 31)) & 0xFFFFFFFF)))) & 0xFFFFFFFF);
return $s0;
} while (false);
$s0 = 5;
return $s0;
} while (false);
$s0 = 4;
return $s0;
} while (false);
$l2 = 0;
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
