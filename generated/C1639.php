<?php
namespace AstroPHP\Internal\Generated;
final class C1639 {
public static function f1639($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l6 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l6;
do {
do {
$l11 = __mul64($l2, $l4);
$t0 = ((__shru64($l11, 32)) & 0xFFFFFFFF);
if ($t0) { break 1; }
$l2 = ($l11 & 0xFFFFFFFF);
$l7 = ((($l3 + $l2) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$t1 = ($l7 < $l2);
if ($t1) { break 1; }
do {
$l2 = ($l4 + 8) & 0xFFFFFFFF;
$l8 = $l7 & ((0 - $l3) & 0xFFFFFFFF);
$l9 = ($l2 + $l8) & 0xFFFFFFFF;
$t2 = ($l9 >= $l2);
if ($t2) { break 1; }
$l10 = 0;
break 3;
} while (false);
$l10 = 0;
$t3 = ($l9 > ((2147483648 - $l3) & 0xFFFFFFFF));
if ($t3) { break 2; }
$l2 = $l8;
$l7 = $l9;
$l10 = $l3;
break 2;
} while (false);
$l10 = 0;
} while (false);
$l3 = $l7;
$l7 = $l2;
do {
do {
do {
$l2 = $l10;
$t4 = ($l2 === 0);
if ($t4) { break 1; }
do {
do {
$t5 = $l3;
if ($t5) { break 1; }
$l10 = $l2;
$t6 = $l2;
if ($t6) { break 2; }
break 4;
} while (false);
C87::f87();
$t7 = C83::f83($l3, $l2);
$l9 = $t7;
$l10 = $l9;
$t8 = ($l9 === 0);
if ($t8) { break 3; }
} while (false);
$t9 = $l0 + 12; $t10 = 0; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$l3 = ($l4 + 4294967295) & 0xFFFFFFFF;
$t11 = $l0 + 4; $t12 = $l3; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0; $t14 = ($l10 + $l7) & 0xFFFFFFFF; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l0 + 8; $t16 = (($l3 < 8)) ? $l3 : (__mul32(($l4 >> (3 & 31)), 7)); if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
break 3;
} while (false);
C1847::f1847($l6, $l5);
$t17 = $l6; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
$t18 = $l0 + 4; $t19 = unpack('P', $__astroPHP_M, $t17)[1]; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
__st64($__astroPHP_M, $t18, $t19);
$t20 = $l0; $t21 = 0; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
break 2;
} while (false);
C1848::f1848(($l6 + 8) & 0xFFFFFFFF, $l5, $l2, $l3);
$t22 = $l6 + 8; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
$t23 = $l0 + 4; $t24 = unpack('P', $__astroPHP_M, $t22)[1]; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
__st64($__astroPHP_M, $t23, $t24);
$t25 = $l0; $t26 = 0; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l6 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
