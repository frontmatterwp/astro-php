<?php
namespace AstroPHP\Internal\Generated;
final class C1779 {
public static function f1779($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
do {
do {
$t0 = ($l4 === 0);
if ($t0) { break 1; }
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l5 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l5 === 0);
if ($t2) { break 1; }
$l5 = __mul32($l5, $l4);
$l6 = $l3;
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l7 = unpack('V', $__astroPHP_M, $t3)[1];
break 2;
} while (false);
$l6 = 0;
} while (false);
$l7 = $l7;
$l8 = $l5;
do {
do {
$l5 = $l6;
$t4 = ($l5 === 0);
if ($t4) { break 1; }
do {
do {
$t5 = $l2;
if ($t5) { break 1; }
C84::f84($l7, $l8, $l5);
$t6 = $l1 + 4; $t7 = $l3; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$l4 = 0;
break 2;
} while (false);
$l6 = __mul32($l4, $l2);
do {
do {
$t8 = ($l4 === 0);
if ($t8) { break 1; }
$t9 = C85::f85($l7, $l8, $l5, $l6);
$l7 = $t9;
break 2;
} while (false);
C84::f84($l7, $l8, $l5);
$l7 = $l5;
} while (false);
$l4 = $l6;
$l5 = $l5;
$l6 = $l7;
$t10 = ($l6 === 0);
if ($t10) { break 3; }
$t11 = $l1 + 4; $t12 = $l6; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$l4 = $l2;
} while (false);
$t13 = $l1; $t14 = $l4; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
} while (false);
$l5 = 4294967295;
} while (false);
$t15 = $l0 + 4; $t16 = $l4; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l0; $t18 = $l5; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
