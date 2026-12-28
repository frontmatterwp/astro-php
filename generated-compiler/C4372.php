<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4372 {
public static function f4372($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l3 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
C4055::f4055(($l3 + 28) & 0xFFFFFFFF, $l1);
do {
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
$t2 = (((((unpack('P', $__astroCompiler_M, $t1)[1]) & 0xFFFFFFFF)) & 255) === 18);
if ($t2) { break 1; }
C4136::f4136(($l3 + 44) & 0xFFFFFFFF, $l1, 0, 0);
do {
$t3 = $l1 + 296; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ((ord($__astroCompiler_M[$t3])) === 9);
if ($t4) { break 1; }
C3526::f3526(($l3 + 16) & 0xFFFFFFFF, $l1);
$t5 = $l3 + 20; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l1 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l3 + 16; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$l2 = ord($__astroCompiler_M[$t6]);
break 3;
} while (false);
C4224::f4224(($l3 + 8) & 0xFFFFFFFF, $l1, $l4, $l2, ($l3 + 44) & 0xFFFFFFFF, ($l3 + 28) & 0xFFFFFFFF);
$t7 = $l3 + 12; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l1 = unpack('V', $__astroCompiler_M, $t7)[1];
$l2 = 34;
break 2;
} while (false);
$t8 = $l1 + 288; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
C4280::f4280($l3, $l1, ((unpack('P', $__astroCompiler_M, $t8)[1]) & 0xFFFFFFFF), ($l3 + 28) & 0xFFFFFFFF);
$t9 = $l3 + 4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l1 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l3; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$l2 = ord($__astroCompiler_M[$t10]);
} while (false);
$t11 = $l0 + 4; $t12 = $l1; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0; $t14 = $l2; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255);
$__astroCompiler_G0 = ($l3 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
