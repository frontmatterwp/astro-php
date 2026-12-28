<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3158 {
public static function f3158($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l9 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l9;
C3157::f3157(($l9 + 16) & 0xFFFFFFFF, $l1, $l8);
$t0 = $l9 + 28; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l10 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l9 + 24; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l11 = ord($__astroCompiler_M[$t1]);
$t2 = $l9 + 20; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l12 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l9 + 16; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l13 = ord($__astroCompiler_M[$t3]);
$t4 = $l8 + 352; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l14 = unpack('V', $__astroCompiler_M, $t4)[1];
C1413::f1413(($l9 + 8) & 0xFFFFFFFF, $l14, 1.0);
$t5 = $l9 + 12; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l15 = unpack('V', $__astroCompiler_M, $t5)[1];
do {
do {
$t6 = $l14 + 8; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l16 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l16 + 16; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l1 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = ($l1 < 40);
if ($t8) { break 1; }
$l1 = (($l1 + 4294967256) & 0xFFFFFFFF) & 4294967292;
$t9 = $l16; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = ($l1 < (unpack('V', $__astroCompiler_M, $t9)[1]));
if ($t10) { break 1; }
$t11 = $l16 + 16; $t12 = $l1; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
break 2;
} while (false);
$t13 = C7214::f7214($l14, 4, 40);
$l1 = $t13;
$t14 = $l1;
if ($t14) { break 1; }
C7216::f7216();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t15 = $l1 + 32; $t16 = 2; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255);
$t17 = $l1 + 28; $t18 = $l10; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l1 + 24; $t20 = $l11; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255);
$t21 = $l1 + 20; $t22 = $l7; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l1 + 16; $t24 = $l6; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255);
$t25 = $l1 + 12; $t26 = $l5; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l1 + 8; $t28 = $l4; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255);
$t29 = $l1 + 4; $t30 = $l12; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l1; $t32 = $l13; if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255);
$t33 = $l1 + 36; $t34 = $l15; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l9 + 28; $t36 = $l14; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255); $__astroCompiler_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroCompiler_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroCompiler_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l9 + 20; $t38 = 21474836485; if ($t37 < 0 || $t37 + 8 > $__astroCompiler_N) __oob($t37);
__st64($__astroCompiler_M, $t37, $t38);
$t39 = $l9 + 16; $t40 = $l1; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
C1414::f1414($l9, 20, $l2, $l3, ($l9 + 16) & 0xFFFFFFFF, $l8);
$t41 = $l9; if ($t41 < 0 || $t41 + 1 > $__astroCompiler_N) __oob($t41);
$l1 = ord($__astroCompiler_M[$t41]);
$t42 = $l9 + 4; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$t43 = $l0 + 4; $t44 = unpack('V', $__astroCompiler_M, $t42)[1]; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255); $__astroCompiler_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroCompiler_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroCompiler_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l0; $t46 = $l1; if ($t45 < 0 || $t45 + 1 > $__astroCompiler_N) __oob($t45);
$__astroCompiler_M[$t45] = chr($t46 & 255);
$__astroCompiler_G0 = ($l9 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
