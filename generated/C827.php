<?php
namespace AstroPHP\Internal\Generated;
final class C827 {
public static function f827($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = ((unpack('V', $__astroPHP_M, $t0)[1]) + 1) & 0xFFFFFFFF;
$t1 = $l0 + 52; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
C825::f825(($l2 + 8) & 0xFFFFFFFF, $l1, $l3, unpack('V', $__astroPHP_M, $t1)[1]);
do {
do {
$t2 = $l2 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = (((unpack('V', $__astroPHP_M, $t2)[1]) & 1) === 0);
if ($t3) { break 1; }
$t4 = $l2 + 12; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = C972::f972(unpack('V', $__astroPHP_M, $t4)[1], $l3);
$t6 = $l0 + 56; $t7 = ((($l3 + $t5) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$l0 = 160;
break 2;
} while (false);
$t8 = $l0 + 52; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l3 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l0 + 56; $t10 = $l3; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0 + 64; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = $l0 + 48; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = C300::f300(unpack('V', $__astroPHP_M, $t11)[1], ($l3 - (unpack('V', $__astroPHP_M, $t12)[1])) & 0xFFFFFFFF);
$l1 = $t13;
do {
$t14 = $l0 + 160; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l3 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = $l0 + 152; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = ($l3 !== (unpack('V', $__astroPHP_M, $t15)[1]));
if ($t16) { break 1; }
C201::f201(($l0 + 152) & 0xFFFFFFFF);
} while (false);
$t17 = $l0 + 156; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = (((unpack('V', $__astroPHP_M, $t17)[1]) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t19 = $l1; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l0 + 160; $t21 = ($l3 + 1) & 0xFFFFFFFF; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$l0 = 0;
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
