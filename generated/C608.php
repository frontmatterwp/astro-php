<?php
namespace AstroPHP\Internal\Generated;
final class C608 {
public static function f608($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = C606::f606($l1, $l2, $l3, 1, 0);
$l3 = $t0;
do {
$t1 = (($l4 & 255) === 0);
if ($t1) { break 1; }
$t2 = $l3 + 28; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$t3 = ((ord($__astroPHP_M[$t2])) === 0);
if ($t3) { break 1; }
$t4 = $l3; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l3 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = C594::f594(unpack('V', $__astroPHP_M, $t4)[1], unpack('V', $__astroPHP_M, $t5)[1]);
$l2 = $t6;
do {
$t7 = $l1 + 328; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l4 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l1 + 320; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = ($l4 !== (unpack('V', $__astroPHP_M, $t8)[1]));
if ($t9) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t10 = $l1 + 324; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = (((unpack('V', $__astroPHP_M, $t10)[1]) + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t12 = $l2; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l1 + 328; $t14 = ($l4 + 1) & 0xFFFFFFFF; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
} while (false);
$t15 = $l0 + 4; $t16 = $l3; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l0; $t18 = 32; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
