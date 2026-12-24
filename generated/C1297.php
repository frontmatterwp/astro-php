<?php
namespace AstroPHP\Internal\Generated;
final class C1297 {
public static function f1297($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = ($l3 !== (unpack('V', $__astroPHP_M, $t1)[1]));
if ($t2) { break 1; }
C1804::f1804($l1, 123);
break 2;
} while (false);
$t3 = $l1 + 8; $t4 = ($l3 + 1) & 0xFFFFFFFF; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l1 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = (((unpack('V', $__astroPHP_M, $t5)[1]) + $l3) & 0xFFFFFFFF); $t7 = 123; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255);
} while (false);
$t8 = $l2 + 4; $t9 = 0; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255);
$t10 = $l2; $t11 = $l1; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
C1298::f1298($l2, 1110986, 4, ($l0 + 48) & 0xFFFFFFFF);
C1291::f1291($l2, 1111116, 10, ($l0 + 8) & 0xFFFFFFFF);
C1292::f1292($l2, 1111610, 3, ($l0 + 24) & 0xFFFFFFFF);
C1299::f1299($l2, 1111134, 14, ($l0 + 32) & 0xFFFFFFFF);
C1141::f1141($l2, 1111613, 5, ($l0 + 36) & 0xFFFFFFFF);
C1142::f1142($l2, 1111618, 8, ($l0 + 49) & 0xFFFFFFFF);
C1142::f1142($l2, 1111626, 6, ($l0 + 50) & 0xFFFFFFFF);
C1142::f1142($l2, 1111256, 7, ($l0 + 51) & 0xFFFFFFFF);
C1142::f1142($l2, 1111632, 8, ($l0 + 52) & 0xFFFFFFFF);
C1142::f1142($l2, 1111126, 8, ($l0 + 53) & 0xFFFFFFFF);
C1142::f1142($l2, 1111014, 8, ($l0 + 54) & 0xFFFFFFFF);
C1142::f1142($l2, 1111695, 8, ($l0 + 55) & 0xFFFFFFFF);
C1295::f1295($l2, 1111640, 13, ($l0 + 56) & 0xFFFFFFFF);
$t12 = $l0; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$t13 = $l2 + 8; $t14 = unpack('P', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
C1143::f1143($l2, 1116211, 5, ($l2 + 8) & 0xFFFFFFFF);
C1143::f1143($l2, 1116216, 3, ((($l2 + 8) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF);
do {
$t15 = $l2; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = (unpack('V', $__astroPHP_M, $t15)[1]) + 52; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$t17 = ((ord($__astroPHP_M[$t16])) !== 1);
if ($t17) { break 1; }
C1144::f1144($l2, 1116219, 5, ($l2 + 8) & 0xFFFFFFFF);
} while (false);
do {
do {
$t18 = $l2; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l0 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = $l0 + 8; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l1 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = $l0; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = ($l1 !== (unpack('V', $__astroPHP_M, $t20)[1]));
if ($t21) { break 1; }
C1804::f1804($l0, 125);
break 2;
} while (false);
$t22 = $l0 + 8; $t23 = ($l1 + 1) & 0xFFFFFFFF; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l0 + 4; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = (((unpack('V', $__astroPHP_M, $t24)[1]) + $l1) & 0xFFFFFFFF); $t26 = 125; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255);
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
