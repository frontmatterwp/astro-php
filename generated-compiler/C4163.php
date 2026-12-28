<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4163 {
public static function f4163($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l6 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l6;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l13 = unpack('P', $__astroCompiler_M, $t0)[1];
do {
do {
do {
$t1 = C3601::f3601($l1, 126);
$t2 = $t1;
if ($t2) { break 1; }
$l1 = $l4;
break 2;
} while (false);
$t3 = $l1 + 553; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l7 = ord($__astroCompiler_M[$t3]);
$t4 = $l1 + 553; $t5 = $l7 | 1; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255);
C4164::f4164(($l6 + 8) & 0xFFFFFFFF, $l1, 0);
$t6 = $l6 + 12; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l8 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l6 + 8; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$l9 = ord($__astroCompiler_M[$t7]);
$t8 = $l1 + 553; $t9 = $l7; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255);
C4025::f4025($l1, ($l13 & 0xFFFFFFFF), ((__shru64($l13, 32)) & 0xFFFFFFFF));
C4164::f4164($l6, $l1, $l5);
$t10 = $l1 + 548; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l7 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = $l6 + 4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l10 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l6; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$l11 = ord($__astroCompiler_M[$t12]);
do {
do {
$t13 = $l1 + 544; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l12 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = $l12 + 8; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l5 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = $l5 + 16; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l1 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = ($l1 < 36);
if ($t16) { break 1; }
$l1 = (($l1 + 4294967260) & 0xFFFFFFFF) & 4294967292;
$t17 = $l5; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = ($l1 < (unpack('V', $__astroCompiler_M, $t17)[1]));
if ($t18) { break 1; }
$t19 = $l5 + 16; $t20 = $l1; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
break 2;
} while (false);
$t21 = C7214::f7214($l12, 4, 36);
$l1 = $t21;
$t22 = ($l1 === 0);
if ($t22) { break 3; }
} while (false);
$t23 = $l1 + 32; $t24 = 4294967295; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l1 + 28; $t26 = $l10; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l1 + 24; $t28 = $l11; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255);
$t29 = $l1 + 20; $t30 = $l8; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l1 + 16; $t32 = $l9; if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255);
$t33 = $l1 + 12; $t34 = $l4; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l1 + 8; $t36 = $l3; if ($t35 < 0 || $t35 + 1 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255);
$t37 = $l1 + 4; $t38 = $l7; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l1; $t40 = $l2; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$l3 = 18;
} while (false);
$t41 = $l0 + 4; $t42 = $l1; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l0; $t44 = $l3; if ($t43 < 0 || $t43 + 1 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255);
$__astroCompiler_G0 = ($l6 + 16) & 0xFFFFFFFF;
return;
} while (false);
C7216::f7216();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
