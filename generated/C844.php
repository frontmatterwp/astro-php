<?php
namespace AstroPHP\Internal\Generated;
final class C844 {
public static function f844($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
do {
do {
$t0 = $l1 + 56; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 52; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l2 === $l3);
if ($t2) { break 1; }
$t3 = $l2; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l4 = ord($__astroPHP_M[$t3]);
$l5 = ($l4 + 4294967248) & 0xFFFFFFFF;
$l6 = $l5;
do {
$t4 = (($l5 & 255) < 10);
if ($t4) { break 1; }
$l5 = $l4 | 32;
$t5 = (((($l5 + 4294967199) & 0xFFFFFFFF) & 255) > 5);
if ($t5) { break 2; }
$l6 = ($l5 + 4294967209) & 0xFFFFFFFF;
} while (false);
$l4 = $l6;
$l5 = ($l2 + 1) & 0xFFFFFFFF;
$t6 = $l1 + 56; $t7 = $l5; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = ($l5 === $l3);
if ($t8) { break 1; }
$t9 = $l5; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$l7 = ord($__astroPHP_M[$t9]);
$l5 = ($l7 + 4294967248) & 0xFFFFFFFF;
$l6 = $l5;
do {
$t10 = (($l5 & 255) < 10);
if ($t10) { break 1; }
$l5 = $l7 | 32;
$t11 = (((($l5 + 4294967199) & 0xFFFFFFFF) & 255) > 5);
if ($t11) { break 2; }
$l6 = ($l5 + 4294967209) & 0xFFFFFFFF;
} while (false);
$l7 = $l6;
$l5 = ($l2 + 2) & 0xFFFFFFFF;
$t12 = $l1 + 56; $t13 = $l5; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = ($l5 === $l3);
if ($t14) { break 1; }
$t15 = $l5; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$l8 = ord($__astroPHP_M[$t15]);
$l5 = ($l8 + 4294967248) & 0xFFFFFFFF;
$l6 = $l5;
do {
$t16 = (($l5 & 255) < 10);
if ($t16) { break 1; }
$l5 = $l8 | 32;
$t17 = (((($l5 + 4294967199) & 0xFFFFFFFF) & 255) > 5);
if ($t17) { break 2; }
$l6 = ($l5 + 4294967209) & 0xFFFFFFFF;
} while (false);
$l6 = $l6;
$l5 = ($l2 + 3) & 0xFFFFFFFF;
$t18 = $l1 + 56; $t19 = $l5; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = ($l5 === $l3);
if ($t20) { break 1; }
$t21 = $l5; if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$l8 = ord($__astroPHP_M[$t21]);
$l3 = ($l8 + 4294967248) & 0xFFFFFFFF;
$l5 = $l3;
do {
$t22 = (($l3 & 255) < 10);
if ($t22) { break 1; }
$l5 = 0;
$l8 = $l8 | 32;
$t23 = (((($l8 + 4294967199) & 0xFFFFFFFF) & 255) > 5);
if ($t23) { break 3; }
$l5 = ($l8 + 4294967209) & 0xFFFFFFFF;
} while (false);
$t24 = $l1 + 56; $t25 = ($l2 + 4) & 0xFFFFFFFF; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$l3 = ((((((($l4 & 255) << (8 & 31)) & 0xFFFFFFFF) | ((($l7 & 255) << (4 & 31)) & 0xFFFFFFFF)) | ($l6 & 255)) << (4 & 31)) & 0xFFFFFFFF) | ($l5 & 255);
$l5 = 1;
break 2;
} while (false);
$l5 = 0;
} while (false);
$t26 = $l0 + 4; $t27 = $l3; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l0; $t29 = $l5; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
