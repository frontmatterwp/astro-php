<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6406 {
public static function f6406($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l5 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l1 + 40; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l6 = ord($__astroCompiler_M[$t2]);
C6407::f6407(($l0 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF, $l2);
C6408::f6408(($l3 + 8) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF, $l2);
$t3 = $l3 + 8; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l7 = ord($__astroCompiler_M[$t3]);
$t4 = $l3 + 12; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l8 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = C6326::f6326(($l1 + 32) & 0xFFFFFFFF, $l2);
$l2 = $t5;
$t6 = $l0 + 40; $t7 = $l6; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255);
$t8 = $l0 + 36; $t9 = 4294967295; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l0 + 32; $t11 = $l2; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0 + 28; $t13 = $l8; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l0 + 24; $t15 = $l7; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255);
$t16 = $l0 + 4; $t17 = $l5; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l0; $t19 = $l4; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l1 + 46; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$t21 = $l0 + 46; $t22 = ord($__astroCompiler_M[$t20]); if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255);
$t23 = $l1 + 45; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$t24 = $l0 + 45; $t25 = ord($__astroCompiler_M[$t23]); if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255);
$t26 = $l1 + 44; if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
$t27 = $l0 + 44; $t28 = ord($__astroCompiler_M[$t26]); if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255);
$t29 = $l1 + 43; if ($t29 < 0 || $t29 + 1 > $__astroCompiler_N) __oob($t29);
$t30 = $l0 + 43; $t31 = ord($__astroCompiler_M[$t29]); if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255);
$t32 = $l1 + 42; if ($t32 < 0 || $t32 + 1 > $__astroCompiler_N) __oob($t32);
$t33 = $l0 + 42; $t34 = ord($__astroCompiler_M[$t32]); if ($t33 < 0 || $t33 + 1 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255);
$t35 = $l1 + 41; if ($t35 < 0 || $t35 + 1 > $__astroCompiler_N) __oob($t35);
$t36 = $l0 + 41; $t37 = ord($__astroCompiler_M[$t35]); if ($t36 < 0 || $t36 + 1 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
