<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2819 {
public static function f2819($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l5 = ($__astroCompiler_G0 - 96) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
$t0 = $l5 + 60; $t1 = $l2; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l5 + 56; $t3 = $l1; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255);
do {
do {
do {
do {
do {
do {
do {
$l6 = $l1 & 255;
$t4 = $l6;
if ($t4 === 0) { break 2; } elseif ($t4 === 1) { break 2; } elseif ($t4 === 2) { break 2; } elseif ($t4 === 3) { break 2; } elseif ($t4 === 4) { break 2; } elseif ($t4 === 5) { break 2; } elseif ($t4 === 6) { break 3; } elseif ($t4 === 7) { break 4; } elseif ($t4 === 8) { break 5; } elseif ($t4 === 9) { break 2; } else { break 1; }
} while (false);
$t5 = ($l6 !== 27);
if ($t5) { break 4; }
} while (false);
$t6 = $l4 + 352; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
C6234::f6234(($l5 + 32) & 0xFFFFFFFF, ($l5 + 56) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t6)[1]);
$t7 = $l5 + 36; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l4 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l5 + 32; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$l6 = ord($__astroCompiler_M[$t8]);
break 5;
} while (false);
$t9 = $l2 + 28; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = unpack('V', $__astroCompiler_M, $t9)[1];
if ($t10) { break 2; }
$t11 = $l2 + 4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l6 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l2; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l3 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = $l4 + 352; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l1 = unpack('V', $__astroCompiler_M, $t13)[1];
C5931::f5931(($l5 + 40) & 0xFFFFFFFF, ($l2 + 8) & 0xFFFFFFFF);
$t14 = $l5 + 40; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l4 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = $l5 + 44; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
C1130::f1130(($l5 + 64) & 0xFFFFFFFF, $l1, $l4, ($l4 + (((unpack('V', $__astroCompiler_M, $t15)[1]) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF);
$t16 = $l5 + 92; $t17 = $l1; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l5 + 88; $t19 = 0; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l5 + 80; $t21 = 4; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
__st64($__astroCompiler_M, $t20, $t21);
$t22 = C2778::f2778($l1, $l3, $l6, ($l5 + 64) & 0xFFFFFFFF, ($l5 + 80) & 0xFFFFFFFF);
$l4 = $t22;
$l6 = 6;
$l1 = 6;
break 4;
} while (false);
do {
$l6 = ($l4 + 224) & 0xFFFFFFFF;
$t23 = C1091::f1091($l2);
$l7 = $t23;
$t24 = C1092::f1092($l6, $l7);
$t25 = $t24 + 8; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l8 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = ($l8 === 0);
if ($t26) { break 1; }
do {
$t27 = ($l3 === 0);
if ($t27) { break 1; }
$t28 = C5759::f5759($l6, $l8);
$t29 = $t28;
if ($t29) { break 2; }
} while (false);
$t30 = $l5 + 92; $t31 = $l8; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l2 + 16; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$t33 = $l5 + 88; $t34 = unpack('V', $__astroCompiler_M, $t32)[1]; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l2 + 8; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
$t36 = $l5 + 80; $t37 = unpack('P', $__astroCompiler_M, $t35)[1]; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
__st64($__astroCompiler_M, $t36, $t37);
$t38 = $l2; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$t39 = $l2 + 4; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
C1076::f1076(($l5 + 48) & 0xFFFFFFFF, ($l5 + 80) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t38)[1], unpack('V', $__astroCompiler_M, $t39)[1], $l4);
$t40 = $l5 + 52; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l4 = unpack('V', $__astroCompiler_M, $t40)[1];
$l6 = 7;
$l1 = 7;
break 4;
} while (false);
$t41 = C2845::f2845($l6, $l7);
$t42 = $t41 + 12; $t43 = 1; if ($t42 < 0 || $t42 + 1 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255);
$t44 = $l2 + 8; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$t45 = $l2 + 12; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
C2835::f2835(($l5 + 80) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t44)[1], unpack('V', $__astroCompiler_M, $t45)[1], $l4);
break 2;
} while (false);
C1314::f1314(($l5 + 80) & 0xFFFFFFFF, ($l5 + 56) & 0xFFFFFFFF, $l4);
} while (false);
$t46 = $l4 + 352; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l6 = unpack('V', $__astroCompiler_M, $t46)[1];
C1067::f1067(($l5 + 24) & 0xFFFFFFFF, ($l5 + 80) & 0xFFFFFFFF, 2, $l4);
$t47 = $l5 + 28; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
C1394::f1394(($l5 + 16) & 0xFFFFFFFF, $l6, 0, 0, 0, unpack('V', $__astroCompiler_M, $t47)[1], $l1, $l2);
$t48 = $l5 + 20; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$l2 = unpack('V', $__astroCompiler_M, $t48)[1];
C1075::f1075(($l5 + 8) & 0xFFFFFFFF, ($l5 + 80) & 0xFFFFFFFF, $l4);
$l1 = 12;
$l6 = 7;
$t49 = $l5 + 12; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$l4 = unpack('V', $__astroCompiler_M, $t49)[1];
} while (false);
$t50 = $l0 + 12; $t51 = $l4; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255); $__astroCompiler_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroCompiler_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroCompiler_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l0 + 8; $t53 = $l6; if ($t52 < 0 || $t52 + 1 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255);
$t54 = $l0 + 4; $t55 = $l2; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroCompiler_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroCompiler_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l0; $t57 = $l1; if ($t56 < 0 || $t56 + 1 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255);
$__astroCompiler_G0 = ($l5 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
