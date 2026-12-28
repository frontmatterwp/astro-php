<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4052 {
public static function f4052($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l2 + 71; $t2 = 0; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255);
C4159::f4159(($l2 + 56) & 0xFFFFFFFF, $l1, ($l2 + 71) & 0xFFFFFFFF);
$t3 = $l2 + 56; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = $l2 + 60; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
C4134::f4134(($l2 + 48) & 0xFFFFFFFF, $l1, $l3, ord($__astroCompiler_M[$t3]), unpack('V', $__astroCompiler_M, $t4)[1], ($l2 + 71) & 0xFFFFFFFF);
$t5 = $l2 + 52; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l4 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l2 + 76; $t7 = $l4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l2 + 48; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$l5 = ord($__astroCompiler_M[$t8]);
$t9 = $l2 + 72; $t10 = $l5; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255);
do {
do {
$t11 = $l2 + 71; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$t12 = ((ord($__astroCompiler_M[$t11])) === 1);
if ($t12) { break 1; }
$l6 = $l5;
break 2;
} while (false);
do {
$t13 = $l1 + 553; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$t14 = (((ord($__astroCompiler_M[$t13])) & 16) === 0);
if ($t14) { break 1; }
C6306::f6306(($l2 + 40) & 0xFFFFFFFF, ($l2 + 72) & 0xFFFFFFFF);
$t15 = $l2 + 40; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = $l2 + 44; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = C4160::f4160(unpack('V', $__astroCompiler_M, $t15)[1], unpack('V', $__astroCompiler_M, $t16)[1]);
C3573::f3573(($l1 + 320) & 0xFFFFFFFF, $t17);
} while (false);
$l6 = 38;
do {
$t18 = (($l5 & 255) !== 38);
if ($t18) { break 1; }
$l3 = ($l4 + 8) & 0xFFFFFFFF;
C6306::f6306(($l2 + 24) & 0xFFFFFFFF, $l3);
$t19 = $l2 + 28; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l5 = unpack('V', $__astroCompiler_M, $t19)[1];
$t20 = $l2 + 24; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l7 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = $l1 + 544; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
C2616::f2616(($l2 + 16) & 0xFFFFFFFF, $l3, unpack('V', $__astroCompiler_M, $t21)[1]);
$t22 = $l2 + 16; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$t23 = $l2 + 20; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
C4106::f4106(($l2 + 8) & 0xFFFFFFFF, $l1, $l7, $l5, ord($__astroCompiler_M[$t22]), unpack('V', $__astroCompiler_M, $t23)[1]);
$t24 = $l2 + 8; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$l1 = ord($__astroCompiler_M[$t24]);
$t25 = $l2 + 12; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$t26 = $l4 + 12; $t27 = unpack('V', $__astroCompiler_M, $t25)[1]; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l4 + 8; $t29 = $l1; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255);
break 2;
} while (false);
$t30 = $l1 + 548; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
C4106::f4106(($l2 + 32) & 0xFFFFFFFF, $l1, $l3, unpack('V', $__astroCompiler_M, $t30)[1], $l5, $l4);
$t31 = $l2 + 36; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l4 = unpack('V', $__astroCompiler_M, $t31)[1];
$t32 = $l2 + 32; if ($t32 < 0 || $t32 + 1 > $__astroCompiler_N) __oob($t32);
$l6 = ord($__astroCompiler_M[$t32]);
} while (false);
$t33 = $l0 + 4; $t34 = $l4; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l0; $t36 = $l6; if ($t35 < 0 || $t35 + 1 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255);
$__astroCompiler_G0 = ($l2 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
