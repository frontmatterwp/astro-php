<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4332 {
public static function f4332($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l7 = unpack('P', $__astroCompiler_M, $t0)[1];
C3604::f3604($l1);
$t1 = $l1 + 288; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('V', $__astroCompiler_M, $t1)[1];
C4183::f4183(($l2 + 8) & 0xFFFFFFFF, $l1);
$t2 = $l2 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l4 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l2 + 8; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l5 = ord($__astroCompiler_M[$t3]);
do {
$t4 = $l1 + 296; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
$t5 = (((((unpack('P', $__astroCompiler_M, $t4)[1]) & 0xFFFFFFFF)) & 255) !== 126);
if ($t5) { break 1; }
$t6 = $l1 + 552; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = (((ord($__astroCompiler_M[$t6])) & 1) === 0);
if ($t7) { break 1; }
$t8 = $l1 + 288; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$l8 = unpack('P', $__astroCompiler_M, $t8)[1];
C3604::f3604($l1);
$t9 = C4324::f4324(($l8 & 0xFFFFFFFF), ((__shru64($l8, 32)) & 0xFFFFFFFF));
C3573::f3573(($l1 + 320) & 0xFFFFFFFF, $t9);
} while (false);
$t10 = $l1 + 553; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$l6 = ord($__astroCompiler_M[$t10]);
$t11 = $l1 + 553; $t12 = $l6 | 1; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255);
C4323::f4323($l2, $l1, $l3, $l5, $l4);
$t13 = $l2 + 4; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l4 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = $l2; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$l3 = ord($__astroCompiler_M[$t14]);
$t15 = $l1 + 553; $t16 = $l6; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255);
do {
$t17 = ($l3 !== 3);
if ($t17) { break 1; }
$t18 = $l4; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = $l4 + 4; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$t20 = C4326::f4326(unpack('V', $__astroCompiler_M, $t18)[1], unpack('V', $__astroCompiler_M, $t19)[1]);
C3573::f3573(($l1 + 320) & 0xFFFFFFFF, $t20);
} while (false);
$t21 = $l0 + 16; $t22 = 4294967295; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l0 + 12; $t24 = $l4; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l0 + 8; $t26 = $l3; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255);
$t27 = $l0; $t28 = $l7; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l1 + 548; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$t30 = $l0 + 4; $t31 = unpack('V', $__astroCompiler_M, $t29)[1]; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
