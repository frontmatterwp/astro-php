<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11529 {
public static function f11529($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l6 = 1;
$l7 = 4;
do {
do {
$l8 = __mul64($l5, $l3);
$t0 = ((((__shru64($l8, 32)) & 0xFFFFFFFF)) === 0);
if ($t0) { break 1; }
$l3 = 0;
break 2;
} while (false);
do {
$l3 = ($l8 & 0xFFFFFFFF);
$t1 = ($l3 <= ((2147483648 - $l4) & 0xFFFFFFFF));
if ($t1) { break 1; }
$l3 = 0;
break 2;
} while (false);
do {
do {
do {
do {
$t2 = ($l1 === 0);
if ($t2) { break 1; }
$t3 = C71::f71($l2, __mul32($l5, $l1), $l4, $l3);
$l7 = $t3;
break 2;
} while (false);
do {
$t4 = $l3;
if ($t4) { break 1; }
$l7 = $l4;
break 3;
} while (false);
C73::f73();
$t5 = C69::f69($l3, $l4);
$l7 = $t5;
} while (false);
$t6 = $l7;
if ($t6) { break 1; }
$t7 = $l0 + 4; $t8 = $l4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
break 2;
} while (false);
$t9 = $l0 + 4; $t10 = $l7; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$l6 = 0;
} while (false);
$l7 = 8;
} while (false);
$t11 = (($l0 + $l7) & 0xFFFFFFFF); $t12 = $l3; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0; $t14 = $l6; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
