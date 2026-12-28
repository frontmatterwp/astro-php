<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3163 {
public static function f3163($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l8 = ($__astroCompiler_G0 - 144) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l8;
C2819::f2819(($l8 + 104) & 0xFFFFFFFF, $l5, $l6, 0, $l7);
$t0 = $l8 + 108; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l9 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l8 + 104; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l10 = ord($__astroCompiler_M[$t1]);
$t2 = $l8 + 112; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = $l8 + 116; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C3156::f3156(($l8 + 64) & 0xFFFFFFFF, $l1, 0, 0, ord($__astroCompiler_M[$t2]), unpack('V', $__astroCompiler_M, $t3)[1], 0, $l7);
$t4 = $l8 + 68; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l6 = unpack('V', $__astroCompiler_M, $t4)[1];
C2835::f2835(($l8 + 72) & 0xFFFFFFFF, $l2, $l3, $l7);
$t5 = C2657::f2657(($l8 + 72) & 0xFFFFFFFF, 15, $l6, $l7);
$l11 = $t5;
$t6 = $l4 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l6 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l5 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l4; $t9 = 0; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
__st64($__astroCompiler_M, $t8, $t9);
$t10 = $l4 + 21; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$l12 = ord($__astroCompiler_M[$t10]);
C1077::f1077(($l8 + 56) & 0xFFFFFFFF, ($l8 + 72) & 0xFFFFFFFF, $l7);
$t11 = $l8 + 60; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = $l4 + 12; $t13 = unpack('V', $__astroCompiler_M, $t11)[1]; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l4 + 8; $t15 = 0; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255);
do {
do {
$t16 = $l12;
if ($t16) { break 1; }
C2835::f2835(($l8 + 88) & 0xFFFFFFFF, $l2, $l3, $l7);
$t17 = C2657::f2657(($l8 + 88) & 0xFFFFFFFF, 29, $l4, $l7);
$l3 = $t17;
$t18 = $l7 + 352; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l4 = unpack('V', $__astroCompiler_M, $t18)[1];
C1075::f1075(($l8 + 48) & 0xFFFFFFFF, ($l8 + 72) & 0xFFFFFFFF, $l7);
$t19 = $l8 + 120; $t20 = 7; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255);
$t21 = $l8 + 116; $t22 = $l3; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l8 + 112; $t24 = 12; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255);
$t25 = $l8 + 108; $t26 = $l11; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l8 + 104; $t28 = 12; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255);
$t29 = $l8 + 52; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$t30 = $l8 + 124; $t31 = unpack('V', $__astroCompiler_M, $t29)[1]; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
C1142::f1142(($l8 + 128) & 0xFFFFFFFF, $l4, ($l8 + 104) & 0xFFFFFFFF);
C2755::f2755(($l8 + 40) & 0xFFFFFFFF, $l4, 0, 0, ($l8 + 128) & 0xFFFFFFFF);
$l4 = 25;
$t32 = $l8 + 44; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
C3158::f3158(($l8 + 32) & 0xFFFFFFFF, $l1, $l5, $l6, $l10, $l9, 25, unpack('V', $__astroCompiler_M, $t32)[1], $l7);
$t33 = $l7 + 352; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l1 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = $l8 + 36; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l3 = unpack('V', $__astroCompiler_M, $t34)[1];
C1075::f1075(($l8 + 24) & 0xFFFFFFFF, ($l8 + 88) & 0xFFFFFFFF, $l7);
$t35 = $l8 + 112; $t36 = 7; if ($t35 < 0 || $t35 + 1 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255);
$t37 = $l8 + 108; $t38 = $l3; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l8 + 104; $t40 = 15; if ($t39 < 0 || $t39 + 1 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255);
$t41 = $l8 + 28; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$t42 = $l8 + 116; $t43 = unpack('V', $__astroCompiler_M, $t41)[1]; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
C1141::f1141(($l8 + 128) & 0xFFFFFFFF, $l1, ($l8 + 104) & 0xFFFFFFFF);
C2755::f2755(($l8 + 16) & 0xFFFFFFFF, $l1, $l5, $l6, ($l8 + 128) & 0xFFFFFFFF);
$t44 = $l8 + 20; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$l7 = unpack('V', $__astroCompiler_M, $t44)[1];
break 2;
} while (false);
$t45 = $l7 + 352; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$l3 = unpack('V', $__astroCompiler_M, $t45)[1];
$t46 = $l8 + 116; $t47 = $l4; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255); $__astroCompiler_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroCompiler_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroCompiler_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l8 + 112; $t49 = 29; if ($t48 < 0 || $t48 + 1 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255);
$t50 = $l8 + 108; $t51 = $l11; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255); $__astroCompiler_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroCompiler_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroCompiler_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l8 + 104; $t53 = 12; if ($t52 < 0 || $t52 + 1 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255);
C1141::f1141(($l8 + 128) & 0xFFFFFFFF, $l3, ($l8 + 104) & 0xFFFFFFFF);
C2755::f2755(($l8 + 8) & 0xFFFFFFFF, $l3, 0, 0, ($l8 + 128) & 0xFFFFFFFF);
$t54 = $l8 + 12; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
C3158::f3158($l8, $l1, $l5, $l6, $l10, $l9, 25, unpack('V', $__astroCompiler_M, $t54)[1], $l7);
$t55 = $l8 + 4; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$l7 = unpack('V', $__astroCompiler_M, $t55)[1];
$l4 = 15;
} while (false);
$t56 = $l0 + 4; $t57 = $l7; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroCompiler_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroCompiler_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l0; $t59 = $l4; if ($t58 < 0 || $t58 + 1 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255);
$__astroCompiler_G0 = ($l8 + 144) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
