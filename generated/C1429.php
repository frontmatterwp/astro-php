<?php
namespace AstroPHP\Internal\Generated;
final class C1429 {
public static function f1429($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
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
$t8 = $l2 + 20; $t9 = 0; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255);
$t10 = $l2 + 16; $t11 = $l1; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
C1146::f1146(($l2 + 16) & 0xFFFFFFFF, 1110986, 4, 1112652);
C1155::f1155(($l2 + 16) & 0xFFFFFFFF, 1111116, 10, $l2);
C1348::f1348(($l2 + 16) & 0xFFFFFFFF, 1111572, 8, ($l0 + 32) & 0xFFFFFFFF);
C1142::f1142(($l2 + 16) & 0xFFFFFFFF, 1111126, 8, 1059993);
$l4 = ($l0 + 44) & 0xFFFFFFFF;
C1299::f1299(($l2 + 16) & 0xFFFFFFFF, 1111134, 14, $l4);
C1157::f1157(($l2 + 16) & 0xFFFFFFFF, 1111613, 5, $l2);
$t12 = $l0 + 28; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l1 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l0 + 24; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l3 = unpack('V', $__astroPHP_M, $t13)[1];
do {
do {
$t14 = $l0 + 44; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = ((unpack('V', $__astroPHP_M, $t14)[1]) === 0);
if ($t15) { break 1; }
$t16 = $l4; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l0 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = $l0; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = $l0 + 4; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
C1744::f1744(($l2 + 8) & 0xFFFFFFFF, $l3, $l1, unpack('V', $__astroPHP_M, $t17)[1], unpack('V', $__astroPHP_M, $t18)[1]);
$t19 = $l2 + 8; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l0 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = $l2 + 12; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l1 = unpack('V', $__astroPHP_M, $t20)[1];
break 2;
} while (false);
$l0 = $l3;
$l1 = $l1;
} while (false);
$t21 = $l2 + 24; $t22 = $l0; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l2 + 28; $t24 = $l1; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
C1143::f1143(($l2 + 16) & 0xFFFFFFFF, 1116211, 5, ($l2 + 24) & 0xFFFFFFFF);
C1143::f1143(($l2 + 16) & 0xFFFFFFFF, 1116216, 3, ($l2 + 28) & 0xFFFFFFFF);
do {
$t25 = $l2 + 16; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = (unpack('V', $__astroPHP_M, $t25)[1]) + 52; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$t27 = ((ord($__astroPHP_M[$t26])) !== 1);
if ($t27) { break 1; }
C1144::f1144(($l2 + 16) & 0xFFFFFFFF, 1116219, 5, ($l2 + 24) & 0xFFFFFFFF);
} while (false);
do {
do {
$t28 = $l2 + 16; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l0 = unpack('V', $__astroPHP_M, $t28)[1];
$t29 = $l0 + 8; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l1 = unpack('V', $__astroPHP_M, $t29)[1];
$t30 = $l0; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$t31 = ($l1 !== (unpack('V', $__astroPHP_M, $t30)[1]));
if ($t31) { break 1; }
C1804::f1804($l0, 125);
break 2;
} while (false);
$t32 = $l0 + 8; $t33 = ($l1 + 1) & 0xFFFFFFFF; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l0 + 4; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = (((unpack('V', $__astroPHP_M, $t34)[1]) + $l1) & 0xFFFFFFFF); $t36 = 125; if ($t35 < 0 || $t35 + 1 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255);
} while (false);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
