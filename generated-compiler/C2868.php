<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2868 {
public static function f2868($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } else { break 1; }
} while (false);
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l1 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l1 + 8; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$t4 = $l3 + 36; $t5 = unpack('P', $__astroCompiler_M, $t3)[1]; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
__st64($__astroCompiler_M, $t4, $t5);
$t6 = $l1 + 16; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l3 + 44; $t8 = unpack('V', $__astroCompiler_M, $t6)[1]; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l1 + 20; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
$t10 = $l3 + 48; $t11 = unpack('P', $__astroCompiler_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
__st64($__astroCompiler_M, $t10, $t11);
$t12 = $l1; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
$t13 = $l3 + 28; $t14 = unpack('P', $__astroCompiler_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
__st64($__astroCompiler_M, $t13, $t14);
$t15 = C1091::f1091(($l3 + 28) & 0xFFFFFFFF);
$t16 = C2845::f2845(($l2 + 224) & 0xFFFFFFFF, $t15);
$t17 = $t16 + 12; $t18 = 1; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255);
$l1 = 7;
$t19 = C1019::f1019($l2, ($l3 + 28) & 0xFFFFFFFF);
$l2 = $t19;
break 3;
} while (false);
$t20 = $l2 + 352; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l4 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = $l1 + 4; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l1 = unpack('V', $__astroCompiler_M, $t21)[1];
C2868::f2868(($l3 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF, $l2);
$t22 = $l3 + 12; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l2 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = $l3 + 8; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$l5 = ord($__astroCompiler_M[$t23]);
$t24 = $l1 + 24; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
$t25 = $l3 + 64; $t26 = unpack('P', $__astroCompiler_M, $t24)[1]; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
__st64($__astroCompiler_M, $t25, $t26);
$t27 = $l1 + 32; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
$t28 = $l3 + 72; $t29 = unpack('P', $__astroCompiler_M, $t27)[1]; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
__st64($__astroCompiler_M, $t28, $t29);
$t30 = $l1 + 16; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
$t31 = $l3 + 56; $t32 = unpack('P', $__astroCompiler_M, $t30)[1]; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
__st64($__astroCompiler_M, $t31, $t32);
C2472::f2472($l3, $l4, 0, 0, $l5, $l2, ($l3 + 56) & 0xFFFFFFFF, 0);
$t33 = $l3 + 4; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l2 = unpack('V', $__astroCompiler_M, $t33)[1];
$l1 = 49;
break 2;
} while (false);
$t34 = $l2 + 352; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$t35 = $l1 + 4; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l1 = unpack('V', $__astroCompiler_M, $t35)[1];
$t36 = $l1; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$t37 = $l1 + 4; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
C2471::f2471(($l3 + 16) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t34)[1], unpack('V', $__astroCompiler_M, $t36)[1], unpack('V', $__astroCompiler_M, $t37)[1]);
$l1 = 27;
$t38 = $l3 + 20; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l2 = unpack('V', $__astroCompiler_M, $t38)[1];
} while (false);
$t39 = $l0 + 4; $t40 = $l2; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l0; $t42 = $l1; if ($t41 < 0 || $t41 + 1 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255);
$__astroCompiler_G0 = ($l3 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
