<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4788 {
public static function f4788($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l4 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$t0 = $l4 + 7; $t1 = $l3; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255);
do {
do {
do {
do {
$t2 = C6184::f6184(($l0 + 8) & 0xFFFFFFFF);
$l3 = $t2;
$t3 = $l3;
if ($t3) { break 1; }
$t4 = $l4 + 8; $t5 = $l0; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l4 + 12; $t7 = ($l4 + 7) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
break 2;
} while (false);
$t8 = C4916::f4916(($l3 + 8) & 0xFFFFFFFF, 1139916);
$l3 = $t8;
$t9 = $l4 + 8; $t10 = $l0; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l4 + 12; $t12 = ($l4 + 7) & 0xFFFFFFFF; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l3;
if ($t13) { break 2; }
} while (false);
C4812::f4812(($l4 + 8) & 0xFFFFFFFF, $l1);
break 2;
} while (false);
$l3 = ($l1 + 160) & 0xFFFFFFFF;
C4747::f4747($l3, 40);
C4812::f4812(($l4 + 8) & 0xFFFFFFFF, $l1);
C4747::f4747($l3, 41);
} while (false);
do {
$t14 = $l0 + 28; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$t15 = ((ord($__astroCompiler_M[$t14])) === 0);
if ($t15) { break 1; }
C5201::f5201(($l1 + 160) & 0xFFFFFFFF, 1139924, 2);
} while (false);
$l3 = ($l1 + 160) & 0xFFFFFFFF;
C4747::f4747($l3, 91);
C4759::f4759(($l0 + 16) & 0xFFFFFFFF, $l1, 0, 0);
C4747::f4747($l3, 93);
$__astroCompiler_G0 = ($l4 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
