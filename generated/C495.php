<?php
namespace AstroPHP\Internal\Generated;
final class C495 {
public static function f495($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l5 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
do {
$l1 = $l1 & 255;
$t0 = ($l1 !== 5);
if ($t0) { break 1; }
$t1 = (($l2 & 4) === 0);
if ($t1) { break 1; }
$t2 = C554::f554(1080268, 5, $l3, $l4);
$l6 = $t2;
do {
$t3 = $l0 + 328; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l7 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l0 + 320; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = ($l7 !== (unpack('V', $__astroPHP_M, $t4)[1]));
if ($t5) { break 1; }
C201::f201(($l0 + 320) & 0xFFFFFFFF);
} while (false);
$t6 = $l0 + 324; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = (((unpack('V', $__astroPHP_M, $t6)[1]) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t8 = $l6; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0 + 328; $t10 = ($l7 + 1) & 0xFFFFFFFF; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
} while (false);
do {
$t11 = ($l1 !== 88);
if ($t11) { break 1; }
$t12 = (($l2 & 2) === 0);
if ($t12) { break 1; }
C463::f463($l5, $l0);
$l2 = 0;
do {
$t13 = $l5 + 9; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$t14 = ord($__astroPHP_M[$t13]);
if ($t14) { break 1; }
$t15 = $l5 + 8; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$t16 = C210::f210(ord($__astroPHP_M[$t15]));
$l2 = $t16;
} while (false);
$t17 = C555::f555(1080273, 5, $l3, $l4, $l2);
$l1 = $t17;
do {
$t18 = $l0 + 328; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l2 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = $l0 + 320; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = ($l2 !== (unpack('V', $__astroPHP_M, $t19)[1]));
if ($t20) { break 1; }
C201::f201(($l0 + 320) & 0xFFFFFFFF);
} while (false);
$t21 = $l0 + 324; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = (((unpack('V', $__astroPHP_M, $t21)[1]) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t23 = $l1; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l0 + 328; $t25 = ($l2 + 1) & 0xFFFFFFFF; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l5 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
