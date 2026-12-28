<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3608 {
public static function f3608($l0, $l1) {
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
$l9 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l8 = unpack('P', $__astroCompiler_M, $t0)[1];
C3604::f3604($l1);
$t1 = $l1 + 288; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('V', $__astroCompiler_M, $t1)[1];
C4183::f4183(($l2 + 8) & 0xFFFFFFFF, $l1);
$t2 = $l1 + 552; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l4 = ord($__astroCompiler_M[$t2]);
$t3 = $l2 + 12; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l5 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l2 + 8; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$l6 = ord($__astroCompiler_M[$t4]);
do {
do {
do {
do {
$t5 = $l1 + 296; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
$t6 = (((((unpack('P', $__astroCompiler_M, $t5)[1]) & 0xFFFFFFFF)) & 255) !== 126);
if ($t6) { break 1; }
$t7 = $l4 & 1;
if ($t7) { break 2; }
} while (false);
$t8 = (($l4 & 1) === 0);
if ($t8) { break 3; }
break 2;
} while (false);
$t9 = $l1 + 288; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
$l9 = unpack('P', $__astroCompiler_M, $t9)[1];
C3604::f3604($l1);
$t10 = C4324::f4324(($l9 & 0xFFFFFFFF), ((__shru64($l9, 32)) & 0xFFFFFFFF));
C3573::f3573(($l1 + 320) & 0xFFFFFFFF, $t10);
$t11 = $l1 + 552; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$t12 = ((ord($__astroCompiler_M[$t11])) === 0);
if ($t12) { break 2; }
} while (false);
$t13 = $l1 + 296; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$t14 = ((ord($__astroCompiler_M[$t13])) !== 99);
if ($t14) { break 1; }
$t15 = C4185::f4185($l1);
$l4 = $t15;
$t16 = ($l4 === 0);
if ($t16) { break 1; }
$t17 = $l4; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = $l4 + 4; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = C4325::f4325(unpack('V', $__astroCompiler_M, $t17)[1], unpack('V', $__astroCompiler_M, $t18)[1]);
C3573::f3573(($l1 + 320) & 0xFFFFFFFF, $t19);
} while (false);
$t20 = $l1 + 553; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$l7 = ord($__astroCompiler_M[$t20]);
$t21 = $l1 + 553; $t22 = $l7 | 1; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255);
C4323::f4323($l2, $l1, $l3, $l6, $l5);
$t23 = $l2 + 4; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l3 = unpack('V', $__astroCompiler_M, $t23)[1];
$t24 = $l2; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$l4 = ord($__astroCompiler_M[$t24]);
$t25 = $l1 + 553; $t26 = $l7; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255);
do {
$t27 = ($l4 !== 3);
if ($t27) { break 1; }
$t28 = $l3; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$t29 = $l3 + 4; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$t30 = C4326::f4326(unpack('V', $__astroCompiler_M, $t28)[1], unpack('V', $__astroCompiler_M, $t29)[1]);
C3573::f3573(($l1 + 320) & 0xFFFFFFFF, $t30);
} while (false);
$t31 = $l0 + 16; $t32 = 4294967295; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l0 + 12; $t34 = $l3; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l0 + 8; $t36 = $l4; if ($t35 < 0 || $t35 + 1 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255);
$t37 = $l0; $t38 = $l8; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l1 + 548; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$t40 = $l0 + 4; $t41 = unpack('V', $__astroCompiler_M, $t39)[1]; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
