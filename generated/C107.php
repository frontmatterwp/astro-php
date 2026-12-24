<?php
namespace AstroPHP\Internal\Generated;
final class C107 {
public static function f107($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l5 = 0;
$l6 = 0;
do {
do {
do {
do {
$l5 = __mul64($l4, $l2);
$t0 = ((__shru64($l5, 32)) & 0xFFFFFFFF);
if ($t0) { break 1; }
$l2 = ($l5 & 0xFFFFFFFF);
$t1 = ($l2 > ((2147483648 - $l3) & 0xFFFFFFFF));
if ($t1) { break 1; }
$t2 = ($l4 === 0);
if ($t2) { break 2; }
$t3 = $l1; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l6 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = ($l6 === 0);
if ($t4) { break 2; }
$l4 = __mul32($l6, $l4);
$l6 = $l3;
$t5 = $l1 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l1 = unpack('V', $__astroPHP_M, $t5)[1];
break 3;
} while (false);
$t6 = $l0 + 4; $t7 = 0; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$l4 = 1;
break 3;
} while (false);
$l6 = 0;
} while (false);
$l1 = $l1;
$l4 = $l4;
do {
do {
do {
$l6 = $l6;
$t8 = ($l6 === 0);
if ($t8) { break 1; }
$t9 = C85::f85($l1, $l4, $l6, $l2);
$l4 = $t9;
break 2;
} while (false);
do {
$t10 = $l2;
if ($t10) { break 1; }
$l4 = $l3;
$l1 = 0;
break 3;
} while (false);
C87::f87();
$t11 = C83::f83($l2, $l3);
$l4 = $t11;
} while (false);
$l1 = $l2;
} while (false);
$l1 = $l1;
do {
$l4 = $l4;
$t12 = $l4;
if ($t12) { break 1; }
$t13 = $l0 + 8; $t14 = $l2; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l0 + 4; $t16 = $l3; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$l4 = 1;
break 2;
} while (false);
$t17 = $l0 + 8; $t18 = $l1; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0 + 4; $t20 = $l4; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$l4 = 0;
} while (false);
$t21 = $l0; $t22 = $l4; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
