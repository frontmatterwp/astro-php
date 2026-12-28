<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5741 {
public static function f5741($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l4 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l5 = unpack('V', $__astroCompiler_M, $t0)[1];
C5735::f5735($l0, $l3);
do {
$t1 = ($l1 !== 1);
if ($t1) { break 1; }
C5742::f5742(($l4 + 8) & 0xFFFFFFFF, ($l0 + 36) & 0xFFFFFFFF, $l5, $l2);
} while (false);
do {
$t2 = $l0 + 20; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l3 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l0 + 12; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = ($l3 !== (unpack('V', $__astroCompiler_M, $t3)[1]));
if ($t4) { break 1; }
C4837::f4837(($l0 + 12) & 0xFFFFFFFF);
} while (false);
$t5 = $l0 + 16; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l1 = ((unpack('V', $__astroCompiler_M, $t5)[1]) + (__mul32($l3, 12))) & 0xFFFFFFFF;
$t6 = $l1 + 8; $t7 = 0; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l1; $t9 = 17179869184; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
__st64($__astroCompiler_M, $t8, $t9);
$t10 = $l0 + 20; $t11 = ($l3 + 1) & 0xFFFFFFFF; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
do {
$t12 = $l0 + 32; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l3 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = $l0 + 24; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = ($l3 !== (unpack('V', $__astroCompiler_M, $t13)[1]));
if ($t14) { break 1; }
C4837::f4837(($l0 + 24) & 0xFFFFFFFF);
} while (false);
$t15 = $l0 + 28; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l1 = ((unpack('V', $__astroCompiler_M, $t15)[1]) + (__mul32($l3, 12))) & 0xFFFFFFFF;
$t16 = $l1 + 8; $t17 = 0; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l1; $t19 = 17179869184; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
__st64($__astroCompiler_M, $t18, $t19);
$t20 = $l0 + 32; $t21 = ($l3 + 1) & 0xFFFFFFFF; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$__astroCompiler_G0 = ($l4 + 16) & 0xFFFFFFFF;
return $l5;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
