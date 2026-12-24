<?php
namespace AstroPHP\Internal\Generated;
final class C1382 {
public static function f1382($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$t0 = $l2 + 8; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l2; $t3 = 0; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
__st64($__astroPHP_M, $t2, $t3);
do {
$t4 = (($l1 & 64) === 0);
if ($t4) { break 1; }
$t5 = $l2 + 8; $t6 = 1; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l2; $t8 = 100; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255);
} while (false);
do {
$t9 = (($l1 & 1) === 0);
if ($t9) { break 1; }
$t10 = $l2 + 8; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = (($l2 + (unpack('V', $__astroPHP_M, $t10)[1])) & 0xFFFFFFFF); $t12 = 103; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255);
$t13 = $l2 + 8; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = $l2 + 8; $t15 = ((unpack('V', $__astroPHP_M, $t13)[1]) + 1) & 0xFFFFFFFF; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
do {
$t16 = (($l1 & 2) === 0);
if ($t16) { break 1; }
$t17 = $l2 + 8; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = (($l2 + (unpack('V', $__astroPHP_M, $t17)[1])) & 0xFFFFFFFF); $t19 = 105; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255);
$t20 = $l2 + 8; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = $l2 + 8; $t22 = ((unpack('V', $__astroPHP_M, $t20)[1]) + 1) & 0xFFFFFFFF; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
} while (false);
do {
$t23 = (($l1 & 4) === 0);
if ($t23) { break 1; }
$t24 = $l2 + 8; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = (($l2 + (unpack('V', $__astroPHP_M, $t24)[1])) & 0xFFFFFFFF); $t26 = 109; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255);
$t27 = $l2 + 8; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = $l2 + 8; $t29 = ((unpack('V', $__astroPHP_M, $t27)[1]) + 1) & 0xFFFFFFFF; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
} while (false);
do {
$t30 = (($l1 & 8) === 0);
if ($t30) { break 1; }
$t31 = $l2 + 8; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = (($l2 + (unpack('V', $__astroPHP_M, $t31)[1])) & 0xFFFFFFFF); $t33 = 115; if ($t32 < 0 || $t32 + 1 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255);
$t34 = $l2 + 8; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = $l2 + 8; $t36 = ((unpack('V', $__astroPHP_M, $t34)[1]) + 1) & 0xFFFFFFFF; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
} while (false);
do {
$t37 = (($l1 & 16) === 0);
if ($t37) { break 1; }
$t38 = $l2 + 8; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$t39 = (($l2 + (unpack('V', $__astroPHP_M, $t38)[1])) & 0xFFFFFFFF); $t40 = 117; if ($t39 < 0 || $t39 + 1 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255);
$t41 = $l2 + 8; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$t42 = $l2 + 8; $t43 = ((unpack('V', $__astroPHP_M, $t41)[1]) + 1) & 0xFFFFFFFF; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255); $__astroPHP_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroPHP_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroPHP_M[$t42 + 3] = chr(($t43 >> 24) & 255);
} while (false);
do {
$t44 = (__s32((__s8_32($l1 & 255))) > __s32(4294967295));
if ($t44) { break 1; }
$t45 = $l2 + 8; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$t46 = (($l2 + (unpack('V', $__astroPHP_M, $t45)[1])) & 0xFFFFFFFF); $t47 = 118; if ($t46 < 0 || $t46 + 1 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255);
$t48 = $l2 + 8; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$t49 = $l2 + 8; $t50 = ((unpack('V', $__astroPHP_M, $t48)[1]) + 1) & 0xFFFFFFFF; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255); $__astroPHP_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroPHP_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroPHP_M[$t49 + 3] = chr(($t50 >> 24) & 255);
} while (false);
do {
$t51 = (($l1 & 32) === 0);
if ($t51) { break 1; }
$t52 = $l2 + 8; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$t53 = (($l2 + (unpack('V', $__astroPHP_M, $t52)[1])) & 0xFFFFFFFF); $t54 = 121; if ($t53 < 0 || $t53 + 1 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255);
$t55 = $l2 + 8; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$t56 = $l2 + 8; $t57 = ((unpack('V', $__astroPHP_M, $t55)[1]) + 1) & 0xFFFFFFFF; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255); $__astroPHP_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroPHP_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroPHP_M[$t56 + 3] = chr(($t57 >> 24) & 255);
} while (false);
$t58 = $l2 + 8; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$t59 = $l0 + 8; $t60 = unpack('V', $__astroPHP_M, $t58)[1]; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$__astroPHP_M[$t59] = chr($t60 & 255); $__astroPHP_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroPHP_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroPHP_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l2; if ($t61 < 0 || $t61 + 8 > $__astroPHP_N) __oob($t61);
$t62 = $l0; $t63 = unpack('P', $__astroPHP_M, $t61)[1]; if ($t62 < 0 || $t62 + 8 > $__astroPHP_N) __oob($t62);
__st64($__astroPHP_M, $t62, $t63);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
