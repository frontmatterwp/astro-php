<?php
namespace AstroPHP\Internal\Generated;
final class C1309 {
public static function f1309($l0, $l1) {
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
C1146::f1146($l2, 1110986, 4, 1111924);
$t12 = $l2 + 8; $t13 = $l0; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
C1310::f1310($l2, 1111932, 10, ($l2 + 8) & 0xFFFFFFFF);
C1311::f1311($l2, 1111888, 6, ($l0 + 24) & 0xFFFFFFFF);
C1308::f1308($l2, 1111901, 5, ($l0 + 64) & 0xFFFFFFFF);
$t14 = $l2 + 8; $t15 = $l0; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
C1312::f1312($l2, 1111065, 10, ($l2 + 8) & 0xFFFFFFFF);
C1313::f1313($l2, 1111942, 10, ($l0 + 65) & 0xFFFFFFFF);
$t16 = $l0; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
$t17 = $l2 + 8; $t18 = unpack('P', $__astroPHP_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
__st64($__astroPHP_M, $t17, $t18);
C1143::f1143($l2, 1116211, 5, ($l2 + 8) & 0xFFFFFFFF);
C1143::f1143($l2, 1116216, 3, ((($l2 + 8) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF);
do {
$t19 = $l2; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = (unpack('V', $__astroPHP_M, $t19)[1]) + 52; if ($t20 < 0 || $t20 + 1 > $__astroPHP_N) __oob($t20);
$t21 = ((ord($__astroPHP_M[$t20])) !== 1);
if ($t21) { break 1; }
C1144::f1144($l2, 1116219, 5, ($l2 + 8) & 0xFFFFFFFF);
} while (false);
do {
do {
$t22 = $l2; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l0 = unpack('V', $__astroPHP_M, $t22)[1];
$t23 = $l0 + 8; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l1 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = $l0; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = ($l1 !== (unpack('V', $__astroPHP_M, $t24)[1]));
if ($t25) { break 1; }
C1804::f1804($l0, 125);
break 2;
} while (false);
$t26 = $l0 + 8; $t27 = ($l1 + 1) & 0xFFFFFFFF; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l0 + 4; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$t29 = (((unpack('V', $__astroPHP_M, $t28)[1]) + $l1) & 0xFFFFFFFF); $t30 = 125; if ($t29 < 0 || $t29 + 1 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255);
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
