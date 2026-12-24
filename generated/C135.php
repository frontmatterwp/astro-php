<?php
namespace AstroPHP\Internal\Generated;
final class C135 {
public static function f135($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l6 = ($__astroPHP_G0 - 96) & 0xFFFFFFFF;
$__astroPHP_G0 = $l6;
$t0 = $l6 + 12; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l6 + 4; $t3 = 4294967296; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
__st64($__astroPHP_M, $t2, $t3);
$t4 = $l3 + 56; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$t5 = $l6 + 72; $t6 = unpack('P', $__astroPHP_M, $t4)[1]; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
__st64($__astroPHP_M, $t5, $t6);
$t7 = $l3 + 48; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$t8 = $l6 + 64; $t9 = unpack('P', $__astroPHP_M, $t7)[1]; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
__st64($__astroPHP_M, $t8, $t9);
$t10 = $l3 + 40; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
$t11 = $l6 + 56; $t12 = unpack('P', $__astroPHP_M, $t10)[1]; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
__st64($__astroPHP_M, $t11, $t12);
$t13 = $l3 + 32; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
$t14 = $l6 + 48; $t15 = unpack('P', $__astroPHP_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
$t16 = $l3 + 24; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
$t17 = $l6 + 40; $t18 = unpack('P', $__astroPHP_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
__st64($__astroPHP_M, $t17, $t18);
$t19 = $l3 + 16; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
$t20 = $l6 + 32; $t21 = unpack('P', $__astroPHP_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
__st64($__astroPHP_M, $t20, $t21);
$t22 = $l3 + 8; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
$t23 = $l6 + 24; $t24 = unpack('P', $__astroPHP_M, $t22)[1]; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
__st64($__astroPHP_M, $t23, $t24);
$t25 = $l3; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
$t26 = $l6 + 16; $t27 = unpack('P', $__astroPHP_M, $t25)[1]; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
__st64($__astroPHP_M, $t26, $t27);
C136::f136(($l6 + 84) & 0xFFFFFFFF, ($l6 + 16) & 0xFFFFFFFF);
$l3 = 0;
do {
$t28 = $l6 + 84; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$t29 = ((unpack('V', $__astroPHP_M, $t28)[1]) !== 1);
if ($t29) { break 1; }
$t30 = $l6 + 88; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l3 = unpack('V', $__astroPHP_M, $t30)[1];
$l7 = $l3;
$t31 = $l6 + 92; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l8 = ((unpack('V', $__astroPHP_M, $t31)[1]) - $l3) & 0xFFFFFFFF;
$l9 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l8;
$l10 = $l9;
$l9 = $l7;
C1863::f1863(($l6 + 4) & 0xFFFFFFFF, ($l1 + $l10) & 0xFFFFFFFF, ($l9 - $l10) & 0xFFFFFFFF);
do {
$t32 = ($l5 === 0);
if ($t32) { break 1; }
$t33 = C1769::f1769(($l6 + 4) & 0xFFFFFFFF);
$l10 = $t33;
C1781::f1781($l10, $l5);
do {
$t34 = ($l5 === 0);
if ($t34) { break 1; }
$t35 = $l10 + 4; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$t36 = $l10 + 8; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
__copy($__astroPHP_M, ((unpack('V', $__astroPHP_M, $t35)[1]) + (unpack('V', $__astroPHP_M, $t36)[1])) & 0xFFFFFFFF, $l4, $l5);
} while (false);
$t37 = $l10 + 8; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$t38 = $l10 + 8; $t39 = ((unpack('V', $__astroPHP_M, $t37)[1]) + $l5) & 0xFFFFFFFF; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
} while (false);
C136::f136(($l6 + 84) & 0xFFFFFFFF, ($l6 + 16) & 0xFFFFFFFF);
$t40 = $l6 + 88; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l8 = unpack('V', $__astroPHP_M, $t40)[1];
$t41 = $l6 + 84; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l10 = unpack('V', $__astroPHP_M, $t41)[1];
$l7 = ($l10) ? $l8 : $l9;
$t42 = $l6 + 92; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l8 = ($l10) ? (((unpack('V', $__astroPHP_M, $t42)[1]) - $l8) & 0xFFFFFFFF) : $l3;
$l3 = ($l3 + $l9) & 0xFFFFFFFF;
$l9 = $l3;
$l3 = $l3;
$t43 = $l10;
if ($t43) { continue 1; }
break;
}
} while (false);
$l5 = $l3;
C1863::f1863(($l6 + 4) & 0xFFFFFFFF, ($l1 + $l5) & 0xFFFFFFFF, ($l2 - $l5) & 0xFFFFFFFF);
$t44 = $l6 + 12; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$t45 = $l0 + 8; $t46 = unpack('V', $__astroPHP_M, $t44)[1]; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l6 + 4; if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
$t48 = $l0; $t49 = unpack('P', $__astroPHP_M, $t47)[1]; if ($t48 < 0 || $t48 + 8 > $__astroPHP_N) __oob($t48);
__st64($__astroPHP_M, $t48, $t49);
$__astroPHP_G0 = ($l6 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
