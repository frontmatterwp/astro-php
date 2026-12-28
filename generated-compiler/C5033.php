<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5033 {
public static function f5033($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l3 + 7; $t1 = $l2; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255);
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l4 = ord($__astroCompiler_M[$t2]);
$t3 = $l3 + 8; $t4 = $l0; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l3 + 12; $t6 = ($l3 + 7) & 0xFFFFFFFF; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
do {
do {
$t7 = (((($l4 + 4294967281) & 0xFFFFFFFF) & 255) < 3);
if ($t7) { break 1; }
C4803::f4803(($l3 + 8) & 0xFFFFFFFF, $l1);
break 2;
} while (false);
$l4 = ($l1 + 160) & 0xFFFFFFFF;
C4747::f4747($l4, 40);
C4803::f4803(($l3 + 8) & 0xFFFFFFFF, $l1);
C4747::f4747($l4, 41);
} while (false);
$l4 = ($l1 + 160) & 0xFFFFFFFF;
C5201::f5201($l4, 1139824, 9);
$t8 = $l0 + 16; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$l5 = ord($__astroCompiler_M[$t8]);
$t9 = $l3 + 8; $t10 = $l0; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l3 + 12; $t12 = ($l3 + 7) & 0xFFFFFFFF; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
do {
do {
$t13 = ($l5 === 15);
if ($t13) { break 1; }
C4805::f4805(($l3 + 8) & 0xFFFFFFFF, $l1);
break 2;
} while (false);
C4747::f4747($l4, 40);
C4805::f4805(($l3 + 8) & 0xFFFFFFFF, $l1);
C4747::f4747($l4, 41);
} while (false);
C5201::f5201($l4, 1141827, 3);
C4757::f4757(($l0 + 24) & 0xFFFFFFFF, $l1, $l2);
C5201::f5201($l4, 1141830, 3);
C4757::f4757(($l0 + 32) & 0xFFFFFFFF, $l1, $l2);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
