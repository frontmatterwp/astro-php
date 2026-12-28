<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4745 {
public static function f4745($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
do {
$t0 = $l0 + 217; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1) { break 1; }
do {
$t2 = $l0 + 398; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ord($__astroCompiler_M[$t2]);
if ($t3) { break 1; }
do {
do {
$t4 = $l0 + 172; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l0 + 392; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l1 = __mul32((unpack('V', $__astroCompiler_M, $t4)[1]), (unpack('V', $__astroCompiler_M, $t5)[1]));
$t6 = ($l1 > 32);
if ($t6) { break 1; }
$t7 = $l0 + 160; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = $l0 + 168; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l2 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = ((((unpack('V', $__astroCompiler_M, $t7)[1]) - $l2) & 0xFFFFFFFF) > 31);
if ($t9) { break 2; }
} while (false);
C7242::f7242(($l0 + 160) & 0xFFFFFFFF, $l1);
return;
} while (false);
$t10 = $l0 + 168; $t11 = ($l2 + $l1) & 0xFFFFFFFF; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0 + 164; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l2 = ((unpack('V', $__astroCompiler_M, $t12)[1]) + $l2) & 0xFFFFFFFF;
$t13 = $l0 + 176; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$l3 = __mul64((ord($__astroCompiler_M[$t13])), 72340172838076673);
$t14 = $l2; $t15 = $l3; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
__st64($__astroCompiler_M, $t14, $t15);
$t16 = $l2 + 8; $t17 = $l3; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
__st64($__astroCompiler_M, $t16, $t17);
$t18 = $l2 + 16; $t19 = $l3; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
__st64($__astroCompiler_M, $t18, $t19);
$t20 = $l2 + 24; $t21 = $l3; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
__st64($__astroCompiler_M, $t20, $t21);
return;
} while (false);
C4769::f4769($l0);
$t22 = $l0 + 398; $t23 = 0; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
