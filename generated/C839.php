<?php
namespace AstroPHP\Internal\Generated;
final class C839 {
public static function f839($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
do {
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l1 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 52; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = ($l1 === (unpack('V', $__astroPHP_M, $t1)[1]));
if ($t2) { break 1; }
$l2 = ($l0 + 76) & 0xFFFFFFFF;
$l3 = ($l0 + 48) & 0xFFFFFFFF;
$l1 = $l1;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
do {
do {
$l1 = $l1;
$t3 = $l1; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l4 = ord($__astroPHP_M[$t3]);
$t4 = ($l4 !== 95);
if ($t4) { break 1; }
do {
do {
$t5 = $l1; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$t6 = (__s32((__s8_32(ord($__astroPHP_M[$t5])))) > __s32(4294967295));
if ($t6) { break 1; }
$t7 = C297::f297($l3);
break 2;
} while (false);
$t8 = $l0 + 56; $t9 = ($l1 + 1) & 0xFFFFFFFF; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
} while (false);
$t10 = $l2; $t11 = 1; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255);
do {
do {
$t12 = $l0 + 56; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l1 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l0 + 52; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = ($l1 === (unpack('V', $__astroPHP_M, $t13)[1]));
if ($t14) { break 1; }
$t15 = $l1; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$t16 = (((((ord($__astroPHP_M[$t15])) + 4294967248) & 0xFFFFFFFF) & 255) < 10);
if ($t16) { break 2; }
} while (false);
C466::f466($l0);
return;
} while (false);
$t17 = $l1; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$t18 = (__s32((__s8_32(ord($__astroPHP_M[$t17])))) > __s32(4294967295));
if ($t18) { break 2; }
$t19 = C297::f297($l3);
break 4;
} while (false);
$t20 = (((($l4 + 4294967248) & 0xFFFFFFFF) & 255) < 10);
if ($t20) { break 2; }
break 5;
} while (false);
$t21 = $l0 + 56; $t22 = ($l1 + 1) & 0xFFFFFFFF; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
break 2;
} while (false);
do {
$t23 = $l1; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$t24 = (__s32((__s8_32(ord($__astroPHP_M[$t23])))) > __s32(4294967295));
if ($t24) { break 1; }
$t25 = C297::f297($l3);
break 2;
} while (false);
$t26 = $l0 + 56; $t27 = ($l1 + 1) & 0xFFFFFFFF; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
} while (false);
$t28 = $l0 + 56; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l4 = unpack('V', $__astroPHP_M, $t28)[1];
$l1 = $l4;
$t29 = $l0 + 52; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$t30 = ($l4 !== (unpack('V', $__astroPHP_M, $t29)[1]));
if ($t30) { continue 1; }
break;
}
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
