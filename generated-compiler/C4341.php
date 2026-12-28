<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4341 {
public static function f4341($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l7 = 0;
$l8 = 0;
$l7 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l7;
do {
do {
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l8 = ord($__astroCompiler_M[$t0]);
$t1 = ($l8 === 25);
if ($t1) { break 1; }
$t2 = ($l8 === 43);
if ($t2) { break 2; }
C4334::f4334(($l7 + 8) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, 64, $l5, $l6);
$l1 = 9;
$t3 = $l7 + 12; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l6 = unpack('V', $__astroCompiler_M, $t3)[1];
break 3;
} while (false);
C4337::f4337(($l7 + 16) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l6, 16, $l5);
$l1 = 7;
$t4 = $l7 + 20; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l6 = unpack('V', $__astroCompiler_M, $t4)[1];
break 2;
} while (false);
C4338::f4338(($l7 + 24) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l6, 16, $l5);
$l1 = 8;
$t5 = $l7 + 28; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l6 = unpack('V', $__astroCompiler_M, $t5)[1];
} while (false);
$t6 = $l0; $t7 = $l1; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255);
$t8 = $l0 + 4; $t9 = $l6; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$__astroCompiler_G0 = ($l7 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
