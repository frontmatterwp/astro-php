<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1736 {
public static function f1736($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0 + 44; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) === 0);
if ($t1) { break 1; }
do {
$t2 = $l1 + 44; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ((ord($__astroCompiler_M[$t2])) !== 2);
if ($t3) { break 1; }
$t4 = C7057::f7057(1111108, 99);
$t5 = $l1 + 48; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = $l1 + 52; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = C6877::f6877($t4, unpack('V', $__astroCompiler_M, $t5)[1], unpack('V', $__astroCompiler_M, $t6)[1]);
C2690::f2690($l2, $t7);
} while (false);
$t8 = $l1 + 8; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = ((ord($__astroCompiler_M[$t8])) !== 2);
if ($t9) { break 1; }
$t10 = C7057::f7057(1111108, 99);
$t11 = $l1 + 12; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = $l1 + 16; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = C6877::f6877($t10, unpack('V', $__astroCompiler_M, $t11)[1], unpack('V', $__astroCompiler_M, $t12)[1]);
C2690::f2690($l2, $t13);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
