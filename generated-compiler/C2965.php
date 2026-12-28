<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2965 {
public static function f2965($l0, $l1, $l2) {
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
$l3 = ($__astroCompiler_G0 - 144) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$l4 = 255;
$l5 = 0;
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 4; } else { break 1; }
} while (false);
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C1090::f1090(($l3 + 128) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t2)[1], $l2);
$t3 = $l3 + 140; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l1 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = C2960::f2960($l1, $l2);
$t5 = $t4;
if ($t5) { break 3; }
$l1 = ($l1) ? 1 : 5;
C1081::f1081(($l3 + 16) & 0xFFFFFFFF, ($l3 + 128) & 0xFFFFFFFF, $l1, $l2);
$t6 = $l3 + 20; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l4 = unpack('V', $__astroCompiler_M, $t6)[1];
C1081::f1081(($l3 + 8) & 0xFFFFFFFF, ($l3 + 128) & 0xFFFFFFFF, $l1, $l2);
$t7 = $l3 + 12; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = C2966::f2966($l4, 7, unpack('V', $__astroCompiler_M, $t7)[1], $l2);
$l5 = $t8;
break 2;
} while (false);
do {
do {
$t9 = $l1 + 4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l1 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l1 + 8; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$t11 = ((ord($__astroCompiler_M[$t10])) === 0);
if ($t11) { break 1; }
C2965::f2965(($l3 + 112) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF, $l2);
$l4 = 255;
$t12 = $l3 + 112; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$l6 = ord($__astroCompiler_M[$t12]);
$t13 = ($l6 !== 255);
if ($t13) { break 2; }
break 4;
} while (false);
$t14 = $l1 + 12; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
C1090::f1090(($l3 + 128) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t14)[1], $l2);
$t15 = $l3 + 140; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l6 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = C2960::f2960($l6, $l2);
$t17 = $t16;
if ($t17) { break 3; }
$l4 = ($l6) ? 1 : 5;
C1081::f1081(($l3 + 40) & 0xFFFFFFFF, ($l3 + 128) & 0xFFFFFFFF, $l4, $l2);
$t18 = $l3 + 44; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l5 = unpack('V', $__astroCompiler_M, $t18)[1];
C1081::f1081(($l3 + 32) & 0xFFFFFFFF, ($l3 + 128) & 0xFFFFFFFF, $l4, $l2);
$t19 = $l3 + 36; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l4 = unpack('V', $__astroCompiler_M, $t19)[1];
$t20 = $l1 + 24; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = $l1 + 28; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
C2971::f2971(($l3 + 24) & 0xFFFFFFFF, $l5, unpack('V', $__astroCompiler_M, $t20)[1], unpack('V', $__astroCompiler_M, $t21)[1], $l2);
$t22 = $l3 + 24; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$t23 = $l3 + 28; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = C2966::f2966($l4, ord($__astroCompiler_M[$t22]), unpack('V', $__astroCompiler_M, $t23)[1], $l2);
$l5 = $t24;
break 2;
} while (false);
$t25 = $l3 + 116; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l5 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = $l3 + 124; $t27 = $l5; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l3 + 120; $t29 = $l6; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255);
C1314::f1314(($l3 + 128) & 0xFFFFFFFF, ($l3 + 120) & 0xFFFFFFFF, $l2);
$l4 = 21;
do {
$t30 = ($l6 !== 21);
if ($t30) { break 1; }
$t31 = $l2 + 352; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
C2616::f2616(($l3 + 104) & 0xFFFFFFFF, ($l5 + 16) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t31)[1]);
$t32 = $l2 + 352; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l6 = unpack('V', $__astroCompiler_M, $t32)[1];
$t33 = $l3 + 108; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l7 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = $l3 + 104; if ($t34 < 0 || $t34 + 1 > $__astroCompiler_N) __oob($t34);
$l8 = ord($__astroCompiler_M[$t34]);
C1069::f1069(($l3 + 96) & 0xFFFFFFFF, ($l3 + 128) & 0xFFFFFFFF, $l2);
$t35 = $l3 + 100; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
C1394::f1394(($l3 + 88) & 0xFFFFFFFF, $l6, 0, 0, 0, unpack('V', $__astroCompiler_M, $t35)[1], $l8, $l7);
$t36 = $l3 + 92; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l6 = unpack('V', $__astroCompiler_M, $t36)[1];
$t37 = $l2 + 352; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l7 = unpack('V', $__astroCompiler_M, $t37)[1];
C1159::f1159(($l3 + 80) & 0xFFFFFFFF, $l7);
$t38 = $l3 + 84; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
C2774::f2774(($l3 + 72) & 0xFFFFFFFF, $l7, 0, 0, 12, $l6, 3, 28, unpack('V', $__astroCompiler_M, $t38)[1]);
$t39 = $l3 + 76; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$t40 = $l5 + 20; $t41 = unpack('V', $__astroCompiler_M, $t39)[1]; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l5 + 16; $t43 = 14; if ($t42 < 0 || $t42 + 1 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255);
C1075::f1075(($l3 + 64) & 0xFFFFFFFF, ($l3 + 128) & 0xFFFFFFFF, $l2);
$t44 = $l3 + 68; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$t45 = $l1 + 24; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$t46 = $l1 + 28; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
C2971::f2971(($l3 + 56) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t44)[1], unpack('V', $__astroCompiler_M, $t45)[1], unpack('V', $__astroCompiler_M, $t46)[1], $l2);
$t47 = $l2 + 352; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$t48 = $l3 + 56; if ($t48 < 0 || $t48 + 1 > $__astroCompiler_N) __oob($t48);
$t49 = $l3 + 60; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
C2777::f2777(($l3 + 48) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t47)[1], 0, 0, 21, $l5, 1, ord($__astroCompiler_M[$t48]), unpack('V', $__astroCompiler_M, $t49)[1]);
$t50 = $l3 + 52; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l5 = unpack('V', $__astroCompiler_M, $t50)[1];
break 3;
} while (false);
C11753::f11753(1094512, 40, 1100132);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = 21;
} while (false);
$t51 = $l0 + 4; $t52 = $l5; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$__astroCompiler_M[$t51] = chr($t52 & 255); $__astroCompiler_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroCompiler_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroCompiler_M[$t51 + 3] = chr(($t52 >> 24) & 255);
$t53 = $l0; $t54 = $l4; if ($t53 < 0 || $t53 + 1 > $__astroCompiler_N) __oob($t53);
$__astroCompiler_M[$t53] = chr($t54 & 255);
$__astroCompiler_G0 = ($l3 + 144) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
