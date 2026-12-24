<?php
namespace AstroPHP\Internal\Generated;
final class C1636 {
public static function f1636($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = ($l2 < 15);
if ($t0) { break 1; }
$t1 = ($l2 > 536870911);
if ($t1) { break 3; }
$l2 = __divu((($l2 << (3 & 31)) & 0xFFFFFFFF), 7);
$l2 = (1 << (((32 - (__clz32((($l2 - ((int)(($l2 !== 0)))) & 0xFFFFFFFF)))) & 0xFFFFFFFF) & 31)) & 0xFFFFFFFF;
break 2;
} while (false);
$l2 = (($l2 < 4)) ? 4 : ((($l2 & 8) + 8) & 0xFFFFFFFF);
} while (false);
$t2 = $l1;
$l1 = $l2;
$l8 = __mul64($t2, $l1);
$t3 = ((__shru64($l8, 32)) & 0xFFFFFFFF);
if ($t3) { break 3; }
$l2 = ($l8 & 0xFFFFFFFF);
$t4 = ($l2 > 4294967288);
if ($t4) { break 3; }
$l5 = ($l1 + 8) & 0xFFFFFFFF;
$l6 = (($l2 + 7) & 0xFFFFFFFF) & 4294967288;
$l2 = ($l5 + $l6) & 0xFFFFFFFF;
$t5 = ($l2 < $l5);
if ($t5) { break 3; }
$t6 = ($l2 > 2147483640);
if ($t6) { break 3; }
do {
do {
$t7 = $l2;
if ($t7) { break 1; }
$l5 = 8;
break 2;
} while (false);
C87::f87();
$t8 = C83::f83($l2, 8);
$l5 = $t8;
} while (false);
$l7 = $l5;
$t9 = $l7;
if ($t9) { break 2; }
C1848::f1848(($l4 + 16) & 0xFFFFFFFF, $l3, 8, $l2);
$t10 = $l4 + 16; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l2 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = $l4 + 20; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l1 = unpack('V', $__astroPHP_M, $t11)[1];
$l5 = 0;
$t12 = (0 === 0);
if ($t12) { break 5; }
break 4;
} while (false);
C1847::f1847(($l4 + 24) & 0xFFFFFFFF, $l3);
$t13 = $l4 + 24; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
$t14 = $l0 + 4; $t15 = unpack('P', $__astroPHP_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
$t16 = $l0; $t17 = 0; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
break 5;
} while (false);
$l5 = ($l1 + 4294967295) & 0xFFFFFFFF;
$l2 = $l5;
$l1 = (($l5 < 8)) ? $l5 : (__mul32(($l1 >> (3 & 31)), 7));
$l3 = ($l7 + $l6) & 0xFFFFFFFF;
$l5 = $l3;
$t18 = $l3;
if ($t18) { break 2; }
break 3;
} while (false);
C1847::f1847(($l4 + 8) & 0xFFFFFFFF, $l3);
$t19 = $l4 + 8; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l2 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = $l4 + 12; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l1 = unpack('V', $__astroPHP_M, $t20)[1];
$l5 = 0;
$t21 = (0 === 0);
if ($t21) { break 2; }
} while (false);
$l3 = $l1;
$l1 = $l5;
do {
$l2 = $l2;
$l5 = ($l2 + 9) & 0xFFFFFFFF;
$t22 = ($l5 === 0);
if ($t22) { break 1; }
__fill($__astroPHP_M, $l1, 255, $l5);
} while (false);
$t23 = $l0 + 12; $t24 = 0; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l0 + 8; $t26 = $l3; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l0 + 4; $t28 = $l2; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l0; $t30 = $l1; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
break 2;
} while (false);
$t31 = $l0 + 8; $t32 = $l1; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l0 + 4; $t34 = $l2; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l0; $t36 = 0; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l4 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
