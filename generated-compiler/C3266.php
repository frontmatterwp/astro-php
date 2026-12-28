<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3266 {
public static function f3266($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
$t0 = $l0 + 112; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 2);
if ($t1) { break 1; }
$t2 = $l2 + 340; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l4 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l4; if ($t3 < 0 || $t3 + 2 > $__astroCompiler_N) __oob($t3);
$t4 = (((ord($__astroCompiler_M[$t3]) | (ord($__astroCompiler_M[$t3 + 1]) << 8))) !== 113);
if ($t4) { break 1; }
$l5 = 0;
do {
$t5 = $l4 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = (unpack('V', $__astroCompiler_M, $t5)[1]) + 66; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = ((ord($__astroCompiler_M[$t6])) !== 1);
if ($t7) { break 1; }
C2724::f2724(($l3 + 8) & 0xFFFFFFFF, $l2, 1);
do {
$t8 = $l3 + 8; if ($t8 < 0 || $t8 + 2 > $__astroCompiler_N) __oob($t8);
$l2 = (ord($__astroCompiler_M[$t8]) | (ord($__astroCompiler_M[$t8 + 1]) << 8));
$t9 = ($l2 === 140);
if ($t9) { break 1; }
$t10 = ($l2 !== 7);
if ($t10) { break 2; }
$t11 = $l3 + 12; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = (unpack('V', $__astroCompiler_M, $t11)[1]) + 29; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$l5 = ord($__astroCompiler_M[$t12]);
break 2;
} while (false);
$l5 = 1;
} while (false);
C2951::f2951(($l0 + 60) & 0xFFFFFFFF, $l5 & 1);
} while (false);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
