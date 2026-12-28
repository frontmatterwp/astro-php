<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10695 {
public static function f10695($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C10468::f10468(($l2 + 32) & 0xFFFFFFFF, $l1);
$t0 = $l2 + 36; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
do {
do {
$t1 = $l2 + 32; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = ($l3 === 4294967295);
if ($t2) { break 1; }
$t3 = $l2 + 48; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$t4 = $l0 + 20; $t5 = unpack('P', $__astroCompiler_M, $t3)[1]; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
__st64($__astroCompiler_M, $t4, $t5);
$t6 = $l2 + 40; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
$t7 = $l0 + 12; $t8 = unpack('P', $__astroCompiler_M, $t6)[1]; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
__st64($__astroCompiler_M, $t7, $t8);
$t9 = $l2 + 56; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
$t10 = $l0 + 28; $t11 = unpack('P', $__astroCompiler_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
__st64($__astroCompiler_M, $t10, $t11);
$t12 = $l0 + 8; $t13 = $l1; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l0 + 4; $t15 = $l3; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l0; $t17 = 4294967295; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
break 2;
} while (false);
C244::f244(($l2 + 24) & 0xFFFFFFFF, $l1);
$t18 = $l2 + 24; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = $l2 + 28; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
C7513::f7513(($l2 + 16) & 0xFFFFFFFF, ($l2 + 32) & 0xFFFFFFFF, 17, unpack('V', $__astroCompiler_M, $t18)[1], unpack('V', $__astroCompiler_M, $t19)[1]);
$l4 = 1;
do {
do {
$t20 = $l2 + 16; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l3 = unpack('V', $__astroCompiler_M, $t20)[1];
$l5 = ($l3) ? $l3 : 1198568;
$t21 = $l2 + 20; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l3 = ($l3) ? (unpack('V', $__astroCompiler_M, $t21)[1]) : 1;
$t22 = C716::f716($l5, $l3, 1204436, 4);
$t23 = ($t22 === 0);
if ($t23) { break 1; }
$l4 = 0;
break 2;
} while (false);
do {
do {
$t24 = C716::f716($l5, $l3, 1206194, 4);
$t25 = $t24;
if ($t25) { break 1; }
do {
$t26 = C716::f716($l5, $l3, 1214596, 9);
$t27 = ($t26 === 0);
if ($t27) { break 1; }
$l4 = 2;
break 4;
} while (false);
do {
$t28 = C716::f716($l5, $l3, 1214605, 15);
$t29 = ($t28 === 0);
if ($t29) { break 1; }
$l4 = 3;
break 4;
} while (false);
do {
$t30 = C716::f716($l5, $l3, 1214620, 6);
$t31 = ($t30 === 0);
if ($t31) { break 1; }
$l4 = 4;
break 4;
} while (false);
do {
$t32 = C716::f716($l5, $l3, 1214626, 8);
$t33 = ($t32 === 0);
if ($t33) { break 1; }
$l4 = 5;
break 4;
} while (false);
$l4 = 7;
do {
$t34 = C716::f716($l5, $l3, 1214634, 7);
$t35 = ($t34 === 0);
if ($t35) { break 1; }
$l4 = 6;
break 4;
} while (false);
$t36 = C716::f716($l5, $l3, 1214641, 8);
$t37 = $t36;
if ($t37) { break 1; }
$l4 = 8;
$t38 = C716::f716($l5, $l3, 1214649, 5);
$t39 = $t38;
if ($t39) { break 1; }
do {
$t40 = C716::f716($l5, $l3, 1214654, 12);
$t41 = ($t40 === 0);
if ($t41) { break 1; }
$l4 = 9;
break 4;
} while (false);
$l4 = 11;
do {
$t42 = C716::f716($l5, $l3, 1214666, 11);
$t43 = ($t42 === 0);
if ($t43) { break 1; }
$l4 = 10;
break 4;
} while (false);
$t44 = C716::f716($l5, $l3, 1214677, 5);
$t45 = $t44;
if ($t45) { break 1; }
do {
$t46 = C716::f716($l5, $l3, 1214682, 11);
$t47 = ($t46 === 0);
if ($t47) { break 1; }
$l4 = 12;
break 4;
} while (false);
do {
$t48 = C716::f716($l5, $l3, 1214693, 17);
$t49 = ($t48 === 0);
if ($t49) { break 1; }
$l4 = 13;
break 4;
} while (false);
do {
$t50 = C716::f716($l5, $l3, 1214710, 13);
$t51 = ($t50 === 0);
if ($t51) { break 1; }
$l4 = 14;
break 4;
} while (false);
$t52 = C716::f716($l5, $l3, 1214723, 8);
$t53 = ($t52 === 0);
if ($t53) { break 2; }
$l4 = 15;
} while (false);
break 2;
} while (false);
C9199::f9199(($l2 + 8) & 0xFFFFFFFF, $l1);
$l4 = 16;
$t54 = $l2 + 12; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$l3 = unpack('V', $__astroCompiler_M, $t54)[1];
$t55 = $l2 + 8; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$l1 = unpack('V', $__astroCompiler_M, $t55)[1];
} while (false);
$t56 = $l0 + 12; $t57 = $l3; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroCompiler_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroCompiler_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l0 + 8; $t59 = $l1; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroCompiler_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroCompiler_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l0 + 4; $t61 = $l4; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255); $__astroCompiler_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroCompiler_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroCompiler_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l0; $t63 = 4294967294; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$__astroCompiler_M[$t62] = chr($t63 & 255); $__astroCompiler_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroCompiler_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroCompiler_M[$t62 + 3] = chr(($t63 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l2 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
