<?php
namespace AstroPHP\Internal\Generated;
final class C1891 {
public static function f1891($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l7 = 0;
$l7 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l7;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = (unpack('V', $__astroPHP_M, $t1)[1]) + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = (__indirect(unpack('V', $__astroPHP_M, $t2)[1], 'I32,I32,I32->I32'))(unpack('V', $__astroPHP_M, $t0)[1], $l1, $l2);
$l2 = $t3;
$t4 = $l7 + 13; $t5 = 0; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255);
$t6 = $l7 + 12; $t7 = $l2; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255);
$t8 = $l7 + 8; $t9 = $l0; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = C1883::f1883(($l7 + 8) & 0xFFFFFFFF, $l3, $l4, $l5, $l6);
$l6 = $t10;
$t11 = $l7 + 13; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$l2 = ord($__astroPHP_M[$t11]);
$t12 = $l7 + 12; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$l1 = ord($__astroPHP_M[$t12]);
$l0 = $l2 | $l1;
do {
$t13 = ($l2 !== 1);
if ($t13) { break 1; }
$t14 = $l1 & 1;
if ($t14) { break 1; }
do {
$t15 = $l6; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l0 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = $l0 + 10; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$t17 = (ord($__astroPHP_M[$t16])) & 128;
if ($t17) { break 1; }
$t18 = $l0; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = $l0 + 4; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = (unpack('V', $__astroPHP_M, $t19)[1]) + 12; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = (__indirect(unpack('V', $__astroPHP_M, $t20)[1], 'I32,I32,I32->I32'))(unpack('V', $__astroPHP_M, $t18)[1], 1155693, 2);
$l0 = $t21;
break 2;
} while (false);
$t22 = $l0; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = $l0 + 4; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = (unpack('V', $__astroPHP_M, $t23)[1]) + 12; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = (__indirect(unpack('V', $__astroPHP_M, $t24)[1], 'I32,I32,I32->I32'))(unpack('V', $__astroPHP_M, $t22)[1], 1155675, 1);
$l0 = $t25;
} while (false);
$__astroPHP_G0 = ($l7 + 16) & 0xFFFFFFFF;
return $l0 & 1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
