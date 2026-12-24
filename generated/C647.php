<?php
namespace AstroPHP\Internal\Generated;
final class C647 {
public static function f647($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l7 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l7;
C648::f648($l7, $l1, $l5);
$t0 = $l7 + 8; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l8 = ord($__astroPHP_M[$t0]);
$t1 = $l7 + 4; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l9 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l7; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$l10 = ord($__astroPHP_M[$t2]);
$t3 = $l1 + 288; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l11 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l5 + 16; if ($t4 < 0 || $t4 + 2 > $__astroPHP_N) __oob($t4);
$l12 = (ord($__astroPHP_M[$t4]) | (ord($__astroPHP_M[$t4 + 1]) << 8));
$t5 = $l7 + 8; $t6 = 0; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l7 + 44; $t8 = 0; if ($t7 < 0 || $t7 + 2 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255);
$t9 = $l7 + 28; $t10 = 0; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = C542::f542($l1, $l11, $l7, ($l12 & 256) >> (8 & 31), 0, 1, 1, ($l7 + 28) & 0xFFFFFFFF);
$l13 = $t11;
$t12 = $l1 + 544; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l14 = unpack('V', $__astroPHP_M, $t12)[1];
$l11 = 2;
do {
$t13 = $l12 & 8;
if ($t13) { break 1; }
$l11 = 1;
$t14 = $l12 & 4;
if ($t14) { break 1; }
$l11 = ((($l12 >> (1 & 31)) & 1) + 4294967295) & 0xFFFFFFFF;
} while (false);
$l15 = $l11;
$t15 = $l1 + 548; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l16 = unpack('V', $__astroPHP_M, $t15)[1];
do {
do {
$t16 = $l14 + 8; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l17 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = $l17 + 16; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l18 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = ($l18 >= 48);
if ($t18) { break 1; }
$l11 = 0;
break 2;
} while (false);
$l11 = 0;
$l18 = (($l18 + 4294967248) & 0xFFFFFFFF) & 4294967292;
$t19 = $l17; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = ($l18 < (unpack('V', $__astroPHP_M, $t19)[1]));
if ($t20) { break 1; }
$t21 = $l17 + 16; $t22 = $l18; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$l11 = $l18;
} while (false);
$l17 = $l11;
$l11 = $l17;
do {
$t23 = $l17;
if ($t23) { break 1; }
$t24 = C1786::f1786($l14, 4, 48);
$l11 = $t24;
} while (false);
do {
$l11 = $l11;
$t25 = ($l11 === 0);
if ($t25) { break 1; }
$t26 = $l11 + 4; $t27 = $l16; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l11; $t29 = $l2; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l6; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
$t31 = $l11 + 8; $t32 = unpack('P', $__astroPHP_M, $t30)[1]; if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
__st64($__astroPHP_M, $t31, $t32);
$t33 = $l6 + 8; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
$t34 = $l11 + 16; $t35 = unpack('P', $__astroPHP_M, $t33)[1]; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
__st64($__astroPHP_M, $t34, $t35);
$t36 = $l11 + 46; $t37 = $l15; if ($t36 < 0 || $t36 + 1 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255);
$t38 = $l11 + 45; $t39 = 0; if ($t38 < 0 || $t38 + 1 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255);
$t40 = $l11 + 44; $t41 = (int)((($l12 & 128) !== 0)); if ($t40 < 0 || $t40 + 1 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255);
$t42 = $l11 + 43; $t43 = ($l12 >> (4 & 31)) & 1; if ($t42 < 0 || $t42 + 1 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255);
$t44 = $l11 + 42; $t45 = $l8; if ($t44 < 0 || $t44 + 1 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255);
$t46 = $l11 + 41; $t47 = $l4; if ($t46 < 0 || $t46 + 1 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255);
$t48 = $l11 + 40; $t49 = $l3; if ($t48 < 0 || $t48 + 1 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255);
$t50 = $l11 + 36; $t51 = 4294967295; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255); $__astroPHP_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroPHP_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroPHP_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l11 + 32; $t53 = $l13; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255); $__astroPHP_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroPHP_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroPHP_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l11 + 28; $t55 = $l9; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l11 + 24; $t57 = $l10; if ($t56 < 0 || $t56 + 1 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255);
C653::f653($l1, $l11);
do {
$t58 = (($l12 & 257) === 0);
if ($t58) { break 1; }
C401::f401($l1, $l5, 61182, 0);
} while (false);
$t59 = $l0 + 4; $t60 = $l11; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$__astroPHP_M[$t59] = chr($t60 & 255); $__astroPHP_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroPHP_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroPHP_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l0; $t62 = 1; if ($t61 < 0 || $t61 + 1 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255);
$__astroPHP_G0 = ($l7 + 48) & 0xFFFFFFFF;
return;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
