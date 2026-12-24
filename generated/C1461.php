<?php
namespace AstroPHP\Internal\Generated;
final class C1461 {
public static function f1461($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l0 = unpack('V', $__astroPHP_M, $t0)[1];
do {
do {
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = ($l3 !== (unpack('V', $__astroPHP_M, $t2)[1]));
if ($t3) { break 1; }
C1804::f1804($l1, 123);
break 2;
} while (false);
$t4 = $l1 + 8; $t5 = ($l3 + 1) & 0xFFFFFFFF; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l1 + 4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = (((unpack('V', $__astroPHP_M, $t6)[1]) + $l3) & 0xFFFFFFFF); $t8 = 123; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255);
} while (false);
$t9 = $l2 + 4; $t10 = 0; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255);
$t11 = $l2; $t12 = $l1; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
C1146::f1146($l2, 1110986, 4, 1112244);
C1460::f1460($l2, 1111456, 4, ($l0 + 8) & 0xFFFFFFFF);
C1370::f1370($l2, 1111460, 5, ($l0 + 16) & 0xFFFFFFFF);
$t13 = $l0; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
$t14 = $l2 + 8; $t15 = unpack('P', $__astroPHP_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
C1143::f1143($l2, 1116211, 5, ($l2 + 8) & 0xFFFFFFFF);
C1143::f1143($l2, 1116216, 3, ((($l2 + 8) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF);
do {
$t16 = $l2; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = (unpack('V', $__astroPHP_M, $t16)[1]) + 52; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$t18 = ((ord($__astroPHP_M[$t17])) !== 1);
if ($t18) { break 1; }
C1144::f1144($l2, 1116219, 5, ($l2 + 8) & 0xFFFFFFFF);
} while (false);
do {
do {
$t19 = $l2; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l1 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = $l1 + 8; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l0 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = $l1; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = ($l0 !== (unpack('V', $__astroPHP_M, $t21)[1]));
if ($t22) { break 1; }
C1804::f1804($l1, 125);
break 2;
} while (false);
$t23 = $l1 + 8; $t24 = ($l0 + 1) & 0xFFFFFFFF; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l1 + 4; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = (((unpack('V', $__astroPHP_M, $t25)[1]) + $l0) & 0xFFFFFFFF); $t27 = 125; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255);
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
