<?php
namespace AstroPHP\Internal\Generated;
final class C1714 {
public static function f1714($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = ((unpack('V', $__astroPHP_M, $t0)[1]) + $l2) & 0xFFFFFFFF;
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l2 = ((unpack('V', $__astroPHP_M, $t1)[1]) + $l2) & 0xFFFFFFFF;
$t2 = $l1 + 12; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$l5 = ord($__astroPHP_M[$t2]);
$t3 = $l1 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l1 = unpack('V', $__astroPHP_M, $t3)[1];
do {
do {
$t4 = $l3;
if ($t4) { break 1; }
$t5 = ($l1 > 65535);
if ($t5) { break 2; }
} while (false);
do {
$t6 = $l0 + 8; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l6 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l0; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = ($l6 !== (unpack('V', $__astroPHP_M, $t7)[1]));
if ($t8) { break 1; }
C864::f864($l0);
} while (false);
$t9 = $l0 + 4; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l3 = ((unpack('V', $__astroPHP_M, $t9)[1]) + (($l6 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t10 = $l3 + 12; $t11 = $l5; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255);
$t12 = $l3 + 8; $t13 = $l1; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l3 + 4; $t15 = $l4; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l3; $t17 = $l2; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l0 + 8; $t19 = ($l6 + 1) & 0xFFFFFFFF; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
return;
} while (false);
$l3 = $l1 & 1023;
$l6 = (((($l1 + 4294901760) & 0xFFFFFFFF) >> (10 & 31)) + 55296) & 0xFFFFFFFF;
do {
$t20 = $l0 + 8; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l1 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = $l0; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = ($l1 !== (unpack('V', $__astroPHP_M, $t21)[1]));
if ($t22) { break 1; }
C864::f864($l0);
} while (false);
$l7 = $l3 | 56320;
$t23 = $l0 + 4; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l3 = ((unpack('V', $__astroPHP_M, $t23)[1]) + (($l1 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t24 = $l3 + 12; $t25 = $l5; if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255);
$t26 = $l3 + 8; $t27 = $l6; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l3 + 4; $t29 = $l4; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l3; $t31 = $l2; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$l3 = ($l1 + 1) & 0xFFFFFFFF;
$t32 = $l0 + 8; $t33 = $l3; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
do {
$t34 = $l0; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = ($l3 !== (unpack('V', $__astroPHP_M, $t34)[1]));
if ($t35) { break 1; }
C864::f864($l0);
} while (false);
$t36 = $l0 + 4; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l3 = ((unpack('V', $__astroPHP_M, $t36)[1]) + (($l3 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t37 = $l3 + 12; $t38 = $l5; if ($t37 < 0 || $t37 + 1 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255);
$t39 = $l3 + 8; $t40 = $l7; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l3 + 4; $t42 = $l4; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l3; $t44 = $l2; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255); $__astroPHP_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroPHP_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroPHP_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l0 + 8; $t46 = ($l1 + 2) & 0xFFFFFFFF; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
