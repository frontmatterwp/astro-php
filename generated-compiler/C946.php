<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C946 {
public static function f946($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l3 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
C4686::f4686(($l3 + 56) & 0xFFFFFFFF, $l1, $l2);
do {
do {
do {
$t0 = $l3 + 60; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l1 === 0);
if ($t1) { break 1; }
$t2 = $l3 + 56; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l2 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l2;
if ($t3) { break 2; }
} while (false);
$t4 = $l0; $t5 = 255; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255);
break 2;
} while (false);
do {
do {
$t6 = $l2; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$l4 = ord($__astroCompiler_M[$t6]);
$t7 = ($l4 === 43);
if ($t7) { break 1; }
do {
$t8 = ($l4 === 62);
if ($t8) { break 1; }
$t9 = ($l4 === 126);
if ($t9) { break 3; }
$t10 = $l0; $t11 = 255; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255);
break 4;
} while (false);
C665::f665(($l3 + 16) & 0xFFFFFFFF, 1, $l2, $l1, 1088036);
$t12 = $l3 + 16; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = $l3 + 20; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
C4686::f4686(($l3 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t12)[1], unpack('V', $__astroCompiler_M, $t13)[1]);
$t14 = $l3 + 8; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
$t15 = $l0 + 4; $t16 = unpack('P', $__astroCompiler_M, $t14)[1]; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
__st64($__astroCompiler_M, $t15, $t16);
$t17 = $l0; $t18 = 0; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255);
break 3;
} while (false);
C665::f665(($l3 + 32) & 0xFFFFFFFF, 1, $l2, $l1, 1088052);
$t19 = $l3 + 32; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$t20 = $l3 + 36; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
C4686::f4686(($l3 + 24) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t19)[1], unpack('V', $__astroCompiler_M, $t20)[1]);
$t21 = $l3 + 24; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
$t22 = $l0 + 4; $t23 = unpack('P', $__astroCompiler_M, $t21)[1]; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
__st64($__astroCompiler_M, $t22, $t23);
$t24 = $l0; $t25 = 2; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255);
break 2;
} while (false);
C665::f665(($l3 + 48) & 0xFFFFFFFF, 1, $l2, $l1, 1088068);
$t26 = $l3 + 48; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$t27 = $l3 + 52; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
C4686::f4686(($l3 + 40) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t26)[1], unpack('V', $__astroCompiler_M, $t27)[1]);
$t28 = $l3 + 40; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
$t29 = $l0 + 4; $t30 = unpack('P', $__astroCompiler_M, $t28)[1]; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
__st64($__astroCompiler_M, $t29, $t30);
$t31 = $l0; $t32 = 3; if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255);
} while (false);
$__astroCompiler_G0 = ($l3 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
