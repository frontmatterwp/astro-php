<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2808 {
public static function f2808($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l5 = 0;
$l5 = 0;
do {
do {
do {
$t0 = ($l1 === 0);
if ($t0) { break 1; }
$t1 = ($l2 === 0);
if ($t1) { break 1; }
$t2 = $l3; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = (((ord($__astroCompiler_M[$t2])) & 255) !== 7);
if ($t3) { break 1; }
$t4 = $l3 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = C1091::f1091(unpack('V', $__astroCompiler_M, $t4)[1]);
$l3 = $t5;
$t6 = C1092::f1092(($l4 + 224) & 0xFFFFFFFF, $l3);
$t7 = $t6 + 8; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l1 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l1;
if ($t8) { break 2; }
} while (false);
break 2;
} while (false);
$l5 = (($l1 === $l2)) ? $l2 : 0;
} while (false);
$t9 = $l0 + 4; $t10 = $l3; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0; $t12 = $l5; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
