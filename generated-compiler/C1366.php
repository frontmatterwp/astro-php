<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1366 {
public static function f1366($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l4 = 0;
$l5 = 0;
$l4 = 255;
$l5 = 0;
do {
$t0 = $l3 + 32; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 255);
if ($t1) { break 1; }
$t2 = $l3 + 34; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = (ord($__astroCompiler_M[$t2])) & 1;
if ($t3) { break 1; }
$t4 = $l1; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = (unpack('V', $__astroCompiler_M, $t4)[1]); if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l5 = unpack('V', $__astroCompiler_M, $t5)[1];
$l3 = ($l3 + 16) & 0xFFFFFFFF;
$t6 = $l5 + 352; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
C1316::f1316(($l5 + 104) & 0xFFFFFFFF, $l3, unpack('V', $__astroCompiler_M, $t6)[1]);
$l4 = 12;
$t7 = C2851::f2851($l2, $l5);
$t8 = C2657::f2657($l3, 15, $t7, $l5);
$l5 = $t8;
} while (false);
$t9 = $l0 + 4; $t10 = $l5; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0; $t12 = $l4; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
