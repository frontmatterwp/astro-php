<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4777 {
public static function f4777($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$l4 = ($l1 + 160) & 0xFFFFFFFF;
C4747::f4747($l4, 35);
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l0 + 12; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C4874::f4874($l1, unpack('V', $__astroCompiler_M, $t0)[1], unpack('V', $__astroCompiler_M, $t1)[1], unpack('V', $__astroCompiler_M, $t2)[1], unpack('V', $__astroCompiler_M, $t3)[1]);
do {
do {
$t4 = $l1 + 304; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = ((unpack('V', $__astroCompiler_M, $t4)[1]) === 4294967295);
if ($t5) { break 1; }
$t6 = $l1 + 328; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
$t7 = $l3 + 16; $t8 = __rotl64((unpack('P', $__astroCompiler_M, $t6)[1]), 32); if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
__st64($__astroCompiler_M, $t7, $t8);
$t9 = C4729::f4729(($l3 + 16) & 0xFFFFFFFF, ($l1 + 304) & 0xFFFFFFFF, $l0);
C4862::f4862(($l3 + 4) & 0xFFFFFFFF, $t9);
$t10 = $l3 + 15; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$t11 = ((ord($__astroCompiler_M[$t10])) === 255);
if ($t11) { break 1; }
$t12 = $l3 + 12; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = $l3 + 24; $t14 = unpack('V', $__astroCompiler_M, $t12)[1]; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l3 + 4; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
$l5 = unpack('P', $__astroCompiler_M, $t15)[1];
$t16 = $l3 + 16; $t17 = $l5; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
__st64($__astroCompiler_M, $t16, $t17);
$t18 = $l3 + 27; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$l0 = ord($__astroCompiler_M[$t18]);
$l1 = (int)(($l0 > 215));
$t19 = $l3 + 20; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l0 = (($l0 + 64) & 0xFFFFFFFF) & 255;
C5201::f5201($l4, ($l1) ? (($l5 & 0xFFFFFFFF)) : (($l3 + 16) & 0xFFFFFFFF), ($l1) ? (unpack('V', $__astroCompiler_M, $t19)[1]) : ((($l0 < 12)) ? $l0 : 12));
C1127::f1127(($l3 + 16) & 0xFFFFFFFF);
break 2;
} while (false);
$t20 = $l0 + 8; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = $l0 + 12; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
C5201::f5201($l4, unpack('V', $__astroCompiler_M, $t20)[1], unpack('V', $__astroCompiler_M, $t21)[1]);
} while (false);
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
