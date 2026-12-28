<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3276 {
public static function f3276($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
$t0 = C6189::f6189($l1);
$l4 = $t0;
$t1 = ($l4 === 0);
if ($t1) { break 1; }
$t2 = C6182::f6182($l4);
$l4 = $t2;
$t3 = $l4; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ((ord($__astroCompiler_M[$t3])) < 48);
if ($t4) { break 1; }
$t5 = $l2 + 352; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
C2616::f2616(($l3 + 8) & 0xFFFFFFFF, $l4, unpack('V', $__astroCompiler_M, $t5)[1]);
$t6 = $l3 + 8; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = $l3 + 12; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
C1393::f1393($l3, ord($__astroCompiler_M[$t6]), unpack('V', $__astroCompiler_M, $t7)[1]);
$t8 = $l3; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$l4 = ord($__astroCompiler_M[$t8]);
$t9 = $l3 + 4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = $l1 + 4; $t11 = unpack('V', $__astroCompiler_M, $t9)[1]; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l1; $t13 = $l4; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255);
} while (false);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
