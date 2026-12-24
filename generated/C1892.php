<?php
namespace AstroPHP\Internal\Generated;
final class C1892 {
public static function f1892($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l11 = 0;
$l11 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l11;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = (unpack('V', $__astroPHP_M, $t1)[1]) + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = (__indirect(unpack('V', $__astroPHP_M, $t2)[1], 'I32,I32,I32->I32'))(unpack('V', $__astroPHP_M, $t0)[1], $l1, $l2);
$l2 = $t3;
$t4 = $l11 + 13; $t5 = 0; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255);
$t6 = $l11 + 12; $t7 = $l2; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255);
$t8 = $l11 + 8; $t9 = $l0; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = C1883::f1883(($l11 + 8) & 0xFFFFFFFF, $l3, $l4, $l5, $l6);
$t11 = C1883::f1883($t10, $l7, $l8, $l9, $l10);
$l10 = $t11;
$t12 = $l11 + 13; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$l2 = ord($__astroPHP_M[$t12]);
$t13 = $l11 + 12; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$l1 = ord($__astroPHP_M[$t13]);
$l0 = $l2 | $l1;
do {
$t14 = ($l2 !== 1);
if ($t14) { break 1; }
$t15 = $l1 & 1;
if ($t15) { break 1; }
do {
$t16 = $l10; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l0 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = $l0 + 10; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$t18 = (ord($__astroPHP_M[$t17])) & 128;
if ($t18) { break 1; }
$t19 = $l0; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = $l0 + 4; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = (unpack('V', $__astroPHP_M, $t20)[1]) + 12; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = (__indirect(unpack('V', $__astroPHP_M, $t21)[1], 'I32,I32,I32->I32'))(unpack('V', $__astroPHP_M, $t19)[1], 1155693, 2);
$l0 = $t22;
break 2;
} while (false);
$t23 = $l0; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = $l0 + 4; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = (unpack('V', $__astroPHP_M, $t24)[1]) + 12; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = (__indirect(unpack('V', $__astroPHP_M, $t25)[1], 'I32,I32,I32->I32'))(unpack('V', $__astroPHP_M, $t23)[1], 1155675, 1);
$l0 = $t26;
} while (false);
$__astroPHP_G0 = ($l11 + 16) & 0xFFFFFFFF;
return $l0 & 1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
