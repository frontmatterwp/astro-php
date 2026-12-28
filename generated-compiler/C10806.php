<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10806 {
public static function f10806($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
C3381::f3381($l0, $l1, $l2 >> (2 & 31));
do {
$l3 = $l2 & 3;
$t0 = ($l3 === 0);
if ($t0) { break 1; }
$l4 = $l2 & 60;
$l1 = ($l1 + $l4) & 0xFFFFFFFF;
$l0 = ($l0 + $l4) & 0xFFFFFFFF;
do {
do {
$t1 = ($l3 !== 1);
if ($t1) { break 1; }
$l2 = 0;
break 2;
} while (false);
$t2 = $l0; if ($t2 < 0 || $t2 + 2 > $__astroCompiler_N) __oob($t2);
$l3 = (ord($__astroCompiler_M[$t2]) | (ord($__astroCompiler_M[$t2 + 1]) << 8));
$t3 = $l1; if ($t3 < 0 || $t3 + 2 > $__astroCompiler_N) __oob($t3);
$t4 = $l0; $t5 = (ord($__astroCompiler_M[$t3]) | (ord($__astroCompiler_M[$t3 + 1]) << 8)); if ($t4 < 0 || $t4 + 2 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255);
$t6 = $l1; $t7 = $l3; if ($t6 < 0 || $t6 + 2 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255);
$t8 = (($l2 & 1) === 0);
if ($t8) { break 2; }
$l2 = 2;
} while (false);
$l0 = ($l0 + $l2) & 0xFFFFFFFF;
$t9 = $l0; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$l3 = ord($__astroCompiler_M[$t9]);
$l2 = ($l1 + $l2) & 0xFFFFFFFF;
$t10 = $l2; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$t11 = $l0; $t12 = ord($__astroCompiler_M[$t10]); if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255);
$t13 = $l2; $t14 = $l3; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
