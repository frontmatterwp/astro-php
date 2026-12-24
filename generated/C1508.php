<?php
namespace AstroPHP\Internal\Generated;
final class C1508 {
public static function f1508($l0, $l1) {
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
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l0 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$t2 = ord($__astroPHP_M[$t1]);
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 3; } else { break 1; }
} while (false);
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
C1176::f1176(unpack('V', $__astroPHP_M, $t3)[1], $l1);
break 3;
} while (false);
do {
do {
$t4 = $l1 + 8; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l3 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l1; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = ($l3 !== (unpack('V', $__astroPHP_M, $t5)[1]));
if ($t6) { break 1; }
C1804::f1804($l1, 123);
break 2;
} while (false);
$t7 = $l1 + 8; $t8 = ($l3 + 1) & 0xFFFFFFFF; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l1 + 4; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = (((unpack('V', $__astroPHP_M, $t9)[1]) + $l3) & 0xFFFFFFFF); $t11 = 123; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255);
} while (false);
$t12 = $l2 + 4; $t13 = 0; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255);
$t14 = $l2; $t15 = $l1; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
C1146::f1146($l2, 1110986, 4, 1115676);
$t16 = $l0 + 4; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = $l2 + 8; $t18 = ((unpack('V', $__astroPHP_M, $t16)[1]) + 8) & 0xFFFFFFFF; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
C1509::f1509($l2, 1111604, 6, ($l2 + 8) & 0xFFFFFFFF);
$t19 = $l0 + 4; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
C1370::f1370($l2, 1113900, 8, ((unpack('V', $__astroPHP_M, $t19)[1]) + 16) & 0xFFFFFFFF);
C1142::f1142($l2, 1111126, 8, 1059993);
C1142::f1142($l2, 1111618, 8, 1059993);
$t20 = $l0 + 4; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = (unpack('V', $__astroPHP_M, $t20)[1]); if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
$t22 = $l2 + 8; $t23 = unpack('P', $__astroPHP_M, $t21)[1]; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
__st64($__astroPHP_M, $t22, $t23);
C1143::f1143($l2, 1116211, 5, ($l2 + 8) & 0xFFFFFFFF);
C1143::f1143($l2, 1116216, 3, ((($l2 + 8) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF);
do {
$t24 = $l2; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = (unpack('V', $__astroPHP_M, $t24)[1]) + 52; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$t26 = ((ord($__astroPHP_M[$t25])) !== 1);
if ($t26) { break 1; }
C1144::f1144($l2, 1116219, 5, ($l2 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t27 = $l2; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l1 = unpack('V', $__astroPHP_M, $t27)[1];
$t28 = $l1 + 8; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l0 = unpack('V', $__astroPHP_M, $t28)[1];
$t29 = $l1; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$t30 = ($l0 !== (unpack('V', $__astroPHP_M, $t29)[1]));
if ($t30) { break 1; }
C1804::f1804($l1, 125);
break 3;
} while (false);
$t31 = $l1 + 8; $t32 = ($l0 + 1) & 0xFFFFFFFF; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l1 + 4; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$t34 = (((unpack('V', $__astroPHP_M, $t33)[1]) + $l0) & 0xFFFFFFFF); $t35 = 125; if ($t34 < 0 || $t34 + 1 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255);
break 2;
} while (false);
$t36 = $l0 + 4; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
C1262::f1262(unpack('V', $__astroPHP_M, $t36)[1], $l1);
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
