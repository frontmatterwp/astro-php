<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11562 {
public static function f11562($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
do {
do {
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1 === 0) { break 3; } elseif ($t1 === 1) { break 1; } elseif ($t1 === 2) { break 2; } else { break 3; }
} while (false);
C11563::f11563($l0, 381);
$t2 = $l0 + 4; $t3 = 0; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255);
$s0 = $l0;
return $s0;
} while (false);
$l0 = 0;
} while (false);
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
