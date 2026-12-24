<?php
namespace AstroPHP\Internal\Generated;
final class C1185 {
public static function f1185($l0, $l1) {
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
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ord($__astroPHP_M[$t0]);
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 4; } else { break 1; }
} while (false);
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
C1177::f1177(unpack('V', $__astroPHP_M, $t2)[1], $l1);
break 4;
} while (false);
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
C1442::f1442(unpack('V', $__astroPHP_M, $t3)[1], $l1);
break 3;
} while (false);
$t4 = $l0 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l0 = unpack('V', $__astroPHP_M, $t4)[1];
do {
do {
$t5 = $l1 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l3 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l1; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = ($l3 !== (unpack('V', $__astroPHP_M, $t6)[1]));
if ($t7) { break 1; }
C1804::f1804($l1, 123);
break 2;
} while (false);
$t8 = $l1 + 8; $t9 = ($l3 + 1) & 0xFFFFFFFF; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l1 + 4; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = (((unpack('V', $__astroPHP_M, $t10)[1]) + $l3) & 0xFFFFFFFF); $t12 = 123; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255);
} while (false);
$t13 = $l2 + 4; $t14 = 0; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255);
$t15 = $l2; $t16 = $l1; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
C1146::f1146($l2, 1110986, 4, 1113660);
$t17 = $l2 + 8; $t18 = $l0; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
C1430::f1430($l2, 1113668, 14, ($l2 + 8) & 0xFFFFFFFF);
C1431::f1431($l2, 1113682, 8, ($l0 + 12) & 0xFFFFFFFF);
C1432::f1432($l2, 1113690, 14, ($l0 + 28) & 0xFFFFFFFF);
$t19 = $l0; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
$t20 = $l2 + 8; $t21 = unpack('P', $__astroPHP_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
__st64($__astroPHP_M, $t20, $t21);
C1143::f1143($l2, 1116211, 5, ($l2 + 8) & 0xFFFFFFFF);
C1143::f1143($l2, 1116216, 3, ((($l2 + 8) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF);
do {
$t22 = $l2; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = (unpack('V', $__astroPHP_M, $t22)[1]) + 52; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$t24 = ((ord($__astroPHP_M[$t23])) !== 1);
if ($t24) { break 1; }
C1144::f1144($l2, 1116219, 5, ($l2 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t25 = $l2; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l0 = unpack('V', $__astroPHP_M, $t25)[1];
$t26 = $l0 + 8; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l1 = unpack('V', $__astroPHP_M, $t26)[1];
$t27 = $l0; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = ($l1 !== (unpack('V', $__astroPHP_M, $t27)[1]));
if ($t28) { break 1; }
C1804::f1804($l0, 125);
break 3;
} while (false);
$t29 = $l0 + 8; $t30 = ($l1 + 1) & 0xFFFFFFFF; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l0 + 4; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = (((unpack('V', $__astroPHP_M, $t31)[1]) + $l1) & 0xFFFFFFFF); $t33 = 125; if ($t32 < 0 || $t32 + 1 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255);
break 2;
} while (false);
$t34 = $l0 + 4; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
C1268::f1268(unpack('V', $__astroPHP_M, $t34)[1], $l1);
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
