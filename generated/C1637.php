<?php
namespace AstroPHP\Internal\Generated;
final class C1637 {
public static function f1637($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
do {
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = ((unpack('V', $__astroPHP_M, $t0)[1]) + 1) & 0xFFFFFFFF;
$t1 = ($l4 === 0);
if ($t1) { break 1; }
$t2 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l5 = unpack('V', $__astroPHP_M, $t2)[1];
$l6 = 0;
do {
$l7 = (($l4 >> (3 & 31)) + ((int)((($l4 & 7) !== 0)))) & 0xFFFFFFFF;
$t3 = ($l7 === 1);
if ($t3) { break 1; }
$l8 = $l7 & 1;
$l7 = $l7 & 1073741822;
$l6 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l9 = $l6;
$l6 = ($l5 + $l9) & 0xFFFFFFFF;
$t4 = $l6; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$l14 = unpack('P', $__astroPHP_M, $t4)[1];
$t5 = $l6; $t6 = __add64(((__shru64(($l14 ^ -1), 7)) & 72340172838076673), ($l14 | 9187201950435737471)); if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
__st64($__astroPHP_M, $t5, $t6);
$l6 = ($l6 + 8) & 0xFFFFFFFF;
$t7 = $l6; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$l14 = unpack('P', $__astroPHP_M, $t7)[1];
$t8 = $l6; $t9 = __add64(((__shru64(($l14 ^ -1), 7)) & 72340172838076673), ($l14 | 9187201950435737471)); if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
__st64($__astroPHP_M, $t8, $t9);
$l10 = ($l7 + 4294967294) & 0xFFFFFFFF;
$l7 = $l10;
$l9 = ($l9 + 16) & 0xFFFFFFFF;
$l6 = $l9;
$t10 = $l10;
if ($t10) { continue 1; }
break;
}
$l6 = $l9;
$t11 = ($l8 === 0);
if ($t11) { break 2; }
} while (false);
$l6 = ($l5 + $l6) & 0xFFFFFFFF;
$t12 = $l6; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$l14 = unpack('P', $__astroPHP_M, $t12)[1];
$t13 = $l6; $t14 = __add64(((__shru64(($l14 ^ -1), 7)) & 72340172838076673), ($l14 | 9187201950435737471)); if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
} while (false);
$t15 = $l0; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l6 = unpack('V', $__astroPHP_M, $t15)[1];
do {
do {
$t16 = ($l4 < 8);
if ($t16) { break 1; }
$t17 = $l6; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
$t18 = (($l6 + $l4) & 0xFFFFFFFF); $t19 = unpack('P', $__astroPHP_M, $t17)[1]; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
__st64($__astroPHP_M, $t18, $t19);
break 2;
} while (false);
$t20 = ($l4 === 0);
if ($t20) { break 1; }
__copy($__astroPHP_M, ($l6 + 8) & 0xFFFFFFFF, $l6, $l4);
} while (false);
do {
$t21 = $l0 + 4; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l5 = unpack('V', $__astroPHP_M, $t21)[1];
$t22 = ($l5 === 4294967295);
if ($t22) { break 1; }
$t23 = $l2 + 20; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l11 = unpack('V', $__astroPHP_M, $t23)[1];
$l7 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$t24 = $l0; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l9 = unpack('V', $__astroPHP_M, $t24)[1];
$l6 = $l7;
$t25 = (($l9 + $l6) & 0xFFFFFFFF); if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$t26 = ((ord($__astroPHP_M[$t25])) !== 128);
if ($t26) { break 1; }
$l12 = ($l9 + (__mul32($l3, ($l6 ^ 4294967295)))) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t27 = (__indirect($l11, 'I32,I32,I32->I64'))($l1, $l0, $l6);
$l14 = $t27;
$t28 = $l0 + 4; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l9 = unpack('V', $__astroPHP_M, $t28)[1];
$l2 = ($l14 & 0xFFFFFFFF);
$l7 = $l9 & $l2;
$l4 = $l7;
$t29 = $l0; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l10 = unpack('V', $__astroPHP_M, $t29)[1];
$t30 = (($l10 + $l7) & 0xFFFFFFFF); if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
$l15 = (unpack('P', $__astroPHP_M, $t30)[1]) & -9187201950435737472;
$l14 = $l15;
do {
$t31 = ($l15 !== 0);
if ($t31) { break 1; }
$l8 = 8;
$l13 = $l7;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l8 = $l8;
$l13 = (($l13 + $l8) & 0xFFFFFFFF) & $l9;
$l4 = $l13;
$t32 = (($l10 + $l13) & 0xFFFFFFFF); if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
$l15 = (unpack('P', $__astroPHP_M, $t32)[1]) & -9187201950435737472;
$l14 = $l15;
$l8 = ($l8 + 8) & 0xFFFFFFFF;
$l13 = $l13;
$t33 = ($l15 === 0);
if ($t33) { continue 1; }
break;
}
} while (false);
$l8 = ((((((__ctz64($l14)) & 0xFFFFFFFF)) >> (3 & 31)) + $l4) & 0xFFFFFFFF) & $l9;
$l4 = $l8;
do {
$t34 = (($l10 + $l8) & 0xFFFFFFFF); if ($t34 < 0 || $t34 + 1 > $__astroPHP_N) __oob($t34);
$t35 = (__s32((__s8_32(ord($__astroPHP_M[$t34])))) < __s32(0));
if ($t35) { break 1; }
$t36 = $l10; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
$l4 = (((__ctz64(((unpack('P', $__astroPHP_M, $t36)[1]) & -9187201950435737472))) & 0xFFFFFFFF)) >> (3 & 31);
} while (false);
do {
$l4 = $l4;
$t37 = ((((($l4 - $l7) & 0xFFFFFFFF) ^ (($l6 - $l7) & 0xFFFFFFFF)) & $l9) < 8);
if ($t37) { break 1; }
$l7 = ($l10 + $l4) & 0xFFFFFFFF;
$t38 = $l7; if ($t38 < 0 || $t38 + 1 > $__astroPHP_N) __oob($t38);
$l8 = ord($__astroPHP_M[$t38]);
$l2 = $l2 >> (25 & 31);
$t39 = $l7; $t40 = $l2; if ($t39 < 0 || $t39 + 1 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255);
$t41 = $l0; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$t42 = (((((unpack('V', $__astroPHP_M, $t41)[1]) + ((($l4 + 4294967288) & 0xFFFFFFFF) & $l9)) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t43 = $l2; if ($t42 < 0 || $t42 + 1 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255);
$l7 = ($l10 + (__mul32($l3, ($l4 ^ 4294967295)))) & 0xFFFFFFFF;
do {
$t44 = ($l8 !== 255);
if ($t44) { break 1; }
$t45 = $l0 + 4; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$l9 = unpack('V', $__astroPHP_M, $t45)[1];
$t46 = $l0; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$t47 = (((unpack('V', $__astroPHP_M, $t46)[1]) + $l6) & 0xFFFFFFFF); $t48 = 255; if ($t47 < 0 || $t47 + 1 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255);
$t49 = $l0; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$t50 = (((((unpack('V', $__astroPHP_M, $t49)[1]) + ($l9 & (($l6 + 4294967288) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t51 = 255; if ($t50 < 0 || $t50 + 1 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255);
$t52 = ($l3 === 0);
if ($t52) { break 4; }
__copy($__astroPHP_M, $l7, $l12, $l3);
break 4;
} while (false);
C1726::f1726($l12, $l7, $l3);
continue 2;
} while (false);
break;
}
$l7 = $l2 >> (25 & 31);
$t53 = (($l10 + $l6) & 0xFFFFFFFF); $t54 = $l7; if ($t53 < 0 || $t53 + 1 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255);
$t55 = $l0; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$t56 = (((((unpack('V', $__astroPHP_M, $t55)[1]) + ($l9 & (($l6 + 4294967288) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t57 = $l7; if ($t56 < 0 || $t56 + 1 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255);
} while (false);
$l7 = ($l6 + 1) & 0xFFFFFFFF;
$t58 = ($l6 !== $l5);
if ($t58) { continue 1; }
break;
}
} while (false);
$t59 = $l0 + 4; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$l6 = unpack('V', $__astroPHP_M, $t59)[1];
$t60 = $l0 + 12; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$t61 = $l0 + 8; $t62 = (((($l6 < 8)) ? $l6 : (__mul32(((($l6 + 1) & 0xFFFFFFFF) >> (3 & 31)), 7))) - (unpack('V', $__astroPHP_M, $t60)[1])) & 0xFFFFFFFF; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255); $__astroPHP_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroPHP_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroPHP_M[$t61 + 3] = chr(($t62 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
