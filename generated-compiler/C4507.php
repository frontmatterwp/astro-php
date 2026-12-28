<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4507 {
public static function f4507($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
do {
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0 + 52; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = ($l1 === (unpack('V', $__astroCompiler_M, $t1)[1]));
if ($t2) { break 1; }
$t3 = $l1; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = (((((ord($__astroCompiler_M[$t3])) + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t4) { break 1; }
$t5 = C3776::f3776($l0);
C4506::f4506($l0);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
