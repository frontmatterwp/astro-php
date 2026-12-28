<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4164 {
public static function f4164($l0, $l1, $l2) {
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
$l9 = 0;
$l10 = 0;
$l3 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l1 + 206; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l4 = ord($__astroCompiler_M[$t0]);
$t1 = $l1 + 207; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l5 = ord($__astroCompiler_M[$t1]);
do {
do {
do {
$t2 = C4056::f4056($l1);
$t3 = $t2;
if ($t3) { break 1; }
C4169::f4169(($l3 + 48) & 0xFFFFFFFF, $l1, $l2);
do {
$t4 = $l3 + 48; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$l6 = ord($__astroCompiler_M[$t4]);
$t5 = ($l6 === 255);
if ($t5) { break 1; }
$t6 = $l3 + 52; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l1 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = ($l6 !== 11);
if ($t7) { break 4; }
$t8 = (($l5 & 1) === 0);
if ($t8) { break 4; }
$t9 = $l1 + 34; $t10 = 1; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255);
$l6 = 11;
break 4;
} while (false);
C4170::f4170(($l3 + 40) & 0xFFFFFFFF, $l1, $l2);
do {
$t11 = $l3 + 40; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$l6 = ord($__astroCompiler_M[$t11]);
$t12 = ($l6 === 255);
if ($t12) { break 1; }
$t13 = $l3 + 44; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l1 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = ($l6 !== 11);
if ($t14) { break 4; }
$t15 = (($l5 & 1) === 0);
if ($t15) { break 4; }
$t16 = $l1 + 34; $t17 = 1; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255);
$l6 = 11;
break 4;
} while (false);
$t18 = $l1 + 288; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l6 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = $l1 + 296; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$l7 = ord($__astroCompiler_M[$t19]);
C4140::f4140(($l3 + 32) & 0xFFFFFFFF, $l1, 1);
$t20 = $l3 + 36; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l8 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = $l3 + 32; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$l9 = ord($__astroCompiler_M[$t21]);
$l10 = 0;
do {
$t22 = ($l7 !== 110);
if ($t22) { break 1; }
$t23 = $l3 + 64; $t24 = $l6; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l1 + 548; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$t26 = $l3 + 68; $t27 = unpack('V', $__astroCompiler_M, $t25)[1]; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$l10 = 1;
} while (false);
$t28 = $l3 + 60; $t29 = $l10; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
do {
do {
do {
do {
$t30 = $l1 + 296; if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
$l10 = ord($__astroCompiler_M[$t30]);
$t31 = ($l10 !== 148);
if ($t31) { break 1; }
$t32 = (($l9 & 255) === 7);
if ($t32) { break 2; }
} while (false);
$t33 = C4171::f4171($l10);
$t34 = $t33;
if ($t34) { break 2; }
C4163::f4163(($l3 + 24) & 0xFFFFFFFF, $l1, $l6, $l9, $l8, $l2);
$t35 = $l3 + 28; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$t36 = $l3 + 76; $t37 = unpack('V', $__astroCompiler_M, $t35)[1]; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l3 + 24; if ($t38 < 0 || $t38 + 1 > $__astroCompiler_N) __oob($t38);
$l6 = ord($__astroCompiler_M[$t38]);
$t39 = $l3 + 72; $t40 = $l6; if ($t39 < 0 || $t39 + 1 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255);
$t41 = $l4 & 1;
if ($t41) { break 3; }
break 5;
} while (false);
C4172::f4172(($l3 + 8) & 0xFFFFFFFF, $l1, $l6, $l8, 0, $l2);
$l6 = 11;
$t42 = $l3 + 12; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$l1 = unpack('V', $__astroCompiler_M, $t42)[1];
$t43 = (($l5 & 1) === 0);
if ($t43) { break 5; }
$t44 = $l1 + 34; $t45 = 1; if ($t44 < 0 || $t44 + 1 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255);
break 5;
} while (false);
C4165::f4165(($l3 + 16) & 0xFFFFFFFF, $l1, $l6, $l9, $l8, ($l3 + 60) & 0xFFFFFFFF, $l2);
$l6 = 12;
$t46 = $l3 + 20; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l1 = unpack('V', $__astroCompiler_M, $t46)[1];
break 4;
} while (false);
C4104::f4104(($l3 + 72) & 0xFFFFFFFF);
$t47 = $l3 + 72; if ($t47 < 0 || $t47 + 1 > $__astroCompiler_N) __oob($t47);
$l6 = ord($__astroCompiler_M[$t47]);
break 2;
} while (false);
C4173::f4173($l3, $l1);
$l6 = 30;
$t48 = $l3 + 4; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$l1 = unpack('V', $__astroCompiler_M, $t48)[1];
break 2;
} while (false);
do {
$t49 = (($l5 & 1) === 0);
if ($t49) { break 1; }
do {
$l1 = $l6 & 255;
$t50 = ($l1 === 19);
if ($t50) { break 1; }
$t51 = ($l1 !== 11);
if ($t51) { break 2; }
$t52 = $l3 + 76; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$t53 = (unpack('V', $__astroCompiler_M, $t52)[1]) + 34; $t54 = 1; if ($t53 < 0 || $t53 + 1 > $__astroCompiler_N) __oob($t53);
$__astroCompiler_M[$t53] = chr($t54 & 255);
break 2;
} while (false);
$t55 = $l3 + 76; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$t56 = (unpack('V', $__astroCompiler_M, $t55)[1]) + 68; $t57 = 1; if ($t56 < 0 || $t56 + 1 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255);
} while (false);
$t58 = $l3 + 76; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$l1 = unpack('V', $__astroCompiler_M, $t58)[1];
} while (false);
$t59 = $l0; $t60 = $l6; if ($t59 < 0 || $t59 + 1 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255);
$t61 = $l0 + 4; $t62 = $l1; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255); $__astroCompiler_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroCompiler_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroCompiler_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$__astroCompiler_G0 = ($l3 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
