<?php
namespace AstroPHP\Internal\Generated;
final class C322 {
public static function f322($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
C839::f839($l0);
do {
do {
do {
do {
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l1 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 52; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = ($l1 === (unpack('V', $__astroPHP_M, $t1)[1]));
if ($t2) { break 1; }
$t3 = $l1; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = ((ord($__astroPHP_M[$t3])) !== 46);
if ($t4) { break 1; }
$l2 = ($l1 + 1) & 0xFFFFFFFF;
$t5 = $l0 + 56; $t6 = $l2; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
do {
$t7 = $l0 + 52; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = ($l2 === (unpack('V', $__astroPHP_M, $t7)[1]));
if ($t8) { break 1; }
$t9 = $l2; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$t10 = (((((ord($__astroPHP_M[$t9])) + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t10) { break 1; }
$t11 = $l0 + 56; $t12 = ($l1 + 2) & 0xFFFFFFFF; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
C839::f839($l0);
} while (false);
$t13 = $l0 + 56; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l1 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = $l0 + 52; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = ($l1 !== (unpack('V', $__astroPHP_M, $t14)[1]));
if ($t15) { break 2; }
$l1 = 150;
break 4;
} while (false);
$t16 = $l0 + 56; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l1 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = $l0 + 52; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = ($l1 === (unpack('V', $__astroPHP_M, $t17)[1]));
if ($t18) { break 2; }
$t19 = $l1; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$t20 = ((ord($__astroPHP_M[$t19])) !== 110);
if ($t20) { break 2; }
$t21 = $l0 + 56; $t22 = ($l1 + 1) & 0xFFFFFFFF; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$l1 = 156;
break 3;
} while (false);
do {
$t23 = $l1; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$l2 = ord($__astroPHP_M[$t23]);
$t24 = (($l2 | 32) === 101);
if ($t24) { break 1; }
$l1 = 150;
break 3;
} while (false);
do {
do {
$t25 = (__s32((__s8_32($l2 & 255))) > __s32(4294967295));
if ($t25) { break 1; }
$t26 = C297::f297(($l0 + 48) & 0xFFFFFFFF);
break 2;
} while (false);
$t27 = $l0 + 56; $t28 = ($l1 + 1) & 0xFFFFFFFF; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
} while (false);
$t29 = C837::f837($l0);
$l1 = 150;
break 2;
} while (false);
$l1 = 255;
do {
$t30 = $l0 + 56; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l2 = unpack('V', $__astroPHP_M, $t30)[1];
$t31 = $l0 + 52; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = ($l2 === (unpack('V', $__astroPHP_M, $t31)[1]));
if ($t32) { break 1; }
$l1 = 255;
$t33 = $l2; if ($t33 < 0 || $t33 + 1 > $__astroPHP_N) __oob($t33);
$l3 = ord($__astroPHP_M[$t33]);
$t34 = (($l3 | 32) !== 101);
if ($t34) { break 1; }
do {
do {
$t35 = (__s32((__s8_32($l3 & 255))) > __s32(4294967295));
if ($t35) { break 1; }
$t36 = C297::f297(($l0 + 48) & 0xFFFFFFFF);
break 2;
} while (false);
$t37 = $l0 + 56; $t38 = ($l2 + 1) & 0xFFFFFFFF; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
} while (false);
$t39 = C837::f837($l0);
$l1 = $t39;
} while (false);
$l1 = $l1;
$l1 = ((($l1 & 255) === 255)) ? 4294967189 : $l1;
} while (false);
$t40 = C836::f836($l0, $l1);
return $t40;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
