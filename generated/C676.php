<?php
namespace AstroPHP\Internal\Generated;
final class C676 {
public static function f676($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l3 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l0 + 553; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l4 = ord($__astroPHP_M[$t0]);
$t1 = $l0 + 288; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l5 = unpack('V', $__astroPHP_M, $t1)[1];
do {
do {
$t2 = $l0 + 552; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$t3 = ord($__astroPHP_M[$t2]);
if ($t3) { break 1; }
$t4 = $l3 + 36; $t5 = 0; if ($t4 < 0 || $t4 + 2 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255);
$t6 = $l3 + 20; $t7 = 0; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
break 2;
} while (false);
C697::f697(($l3 + 20) & 0xFFFFFFFF, $l0);
} while (false);
$t8 = $l3 + 36; if ($t8 < 0 || $t8 + 2 > $__astroPHP_N) __oob($t8);
$t9 = $l0 + 553; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$t10 = $l0 + 553; $t11 = ((((ord($__astroPHP_M[$t8]) | (ord($__astroPHP_M[$t8 + 1]) << 8))) & 1) ? 64 : 0) | (ord($__astroPHP_M[$t9])); if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255);
C698::f698(($l3 + 8) & 0xFFFFFFFF, $l0, $l5, ($l3 + 20) & 0xFFFFFFFF, $l2);
$t12 = $l3 + 12; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l6 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l3 + 44; $t14 = $l6; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l3 + 8; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$l7 = ord($__astroPHP_M[$t15]);
$l8 = $l7;
$t16 = $l3 + 40; $t17 = $l8; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255);
$t18 = C1582::f1582(($l3 + 40) & 0xFFFFFFFF);
$l9 = $t18;
$t19 = $l0 + 553; $t20 = $l4; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255);
$t21 = $l0 + 548; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l10 = unpack('V', $__astroPHP_M, $t21)[1];
do {
do {
$t22 = $l0 + 544; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l4 = unpack('V', $__astroPHP_M, $t22)[1];
$t23 = $l4 + 8; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l5 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = $l5 + 16; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l11 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = ($l11 >= 76);
if ($t25) { break 1; }
$l2 = 0;
break 2;
} while (false);
$l2 = 0;
$l11 = (($l11 + 4294967220) & 0xFFFFFFFF) & 4294967292;
$t26 = $l5; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$t27 = ($l11 < (unpack('V', $__astroPHP_M, $t26)[1]));
if ($t27) { break 1; }
$t28 = $l5 + 16; $t29 = $l11; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$l2 = $l11;
} while (false);
$l5 = $l2;
$l2 = $l5;
do {
$t30 = $l5;
if ($t30) { break 1; }
$t31 = C1786::f1786($l4, 4, 76);
$l2 = $t31;
} while (false);
do {
$l2 = $l2;
$t32 = ($l2 === 0);
if ($t32) { break 1; }
$t33 = $l2 + 72; $t34 = $l9 | ((int)((((($l7 + 4294967261) & 0xFFFFFFFF) & 255) < 2))); if ($t33 < 0 || $t33 + 1 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255);
$t35 = $l2 + 64; $t36 = -4294967296; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
__st64($__astroPHP_M, $t35, $t36);
$t37 = $l2 + 60; $t38 = 2; if ($t37 < 0 || $t37 + 1 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255);
$t39 = $l2 + 28; $t40 = $l4; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l2 + 24; $t42 = 0; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l2 + 16; $t44 = 4; if ($t43 < 0 || $t43 + 8 > $__astroPHP_N) __oob($t43);
__st64($__astroPHP_M, $t43, $t44);
$t45 = $l2 + 12; $t46 = $l6; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l2 + 8; $t48 = $l8; if ($t47 < 0 || $t47 + 1 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255);
$t49 = $l2 + 4; $t50 = $l10; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255); $__astroPHP_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroPHP_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroPHP_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l2; $t52 = $l1; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255); $__astroPHP_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroPHP_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroPHP_M[$t51 + 3] = chr(($t52 >> 24) & 255);
do {
$t53 = $l0 + 553; if ($t53 < 0 || $t53 + 1 > $__astroPHP_N) __oob($t53);
$t54 = (__s32((__s8_32(ord($__astroPHP_M[$t53])))) > __s32(4294967295));
if ($t54) { break 1; }
C445::f445(($l0 + 360) & 0xFFFFFFFF, $l2);
} while (false);
$__astroPHP_G0 = ($l3 + 48) & 0xFFFFFFFF;
$s0 = $l2;
return $s0;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
