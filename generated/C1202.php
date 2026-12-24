<?php
namespace AstroPHP\Internal\Generated;
final class C1202 {
public static function f1202($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = ($l3 !== (unpack('V', $__astroPHP_M, $t1)[1]));
if ($t2) { break 1; }
C1804::f1804($l1, 91);
break 2;
} while (false);
$t3 = $l1 + 8; $t4 = ($l3 + 1) & 0xFFFFFFFF; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l1 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = (((unpack('V', $__astroPHP_M, $t5)[1]) + $l3) & 0xFFFFFFFF); $t7 = 91; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255);
} while (false);
do {
$t8 = $l0 + 4; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l3 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = ($l3 === 0);
if ($t9) { break 1; }
$t10 = $l0; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l4 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = $l2 + 12; $t12 = $l4; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
C1138::f1138(($l2 + 12) & 0xFFFFFFFF, $l1);
$l0 = (int)(($l3 === 1));
$t13 = $l0;
if ($t13) { break 1; }
$l5 = ($l0) ? 0 : 36;
$l0 = ($l5 - (__mul32($l3, 36))) & 0xFFFFFFFF;
$l3 = ($l4 + 36) & 0xFFFFFFFF;
$l4 = ($l3 + $l5) & 0xFFFFFFFF;
$l3 = $l3;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l3;
$l3 = $l4;
$l4 = $l0;
do {
do {
$t14 = $l1 + 8; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l0 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = $l1; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = ($l0 !== (unpack('V', $__astroPHP_M, $t15)[1]));
if ($t16) { break 1; }
C1804::f1804($l1, 44);
break 2;
} while (false);
$t17 = $l1 + 8; $t18 = ($l0 + 1) & 0xFFFFFFFF; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l1 + 4; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = (((unpack('V', $__astroPHP_M, $t19)[1]) + $l0) & 0xFFFFFFFF); $t21 = 44; if ($t20 < 0 || $t20 + 1 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255);
} while (false);
$t22 = $l2 + 12; $t23 = $l5; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
C1138::f1138(($l2 + 12) & 0xFFFFFFFF, $l1);
$l5 = ($l4 + 36) & 0xFFFFFFFF;
$l0 = $l5;
$l4 = ($l3 + 36) & 0xFFFFFFFF;
$l3 = $l3;
$t24 = $l5;
if ($t24) { continue 1; }
break;
}
} while (false);
do {
do {
$t25 = $l1 + 8; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l3 = unpack('V', $__astroPHP_M, $t25)[1];
$t26 = $l1; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$t27 = ($l3 !== (unpack('V', $__astroPHP_M, $t26)[1]));
if ($t27) { break 1; }
C1804::f1804($l1, 93);
break 2;
} while (false);
$t28 = $l1 + 8; $t29 = ($l3 + 1) & 0xFFFFFFFF; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l1 + 4; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$t31 = (((unpack('V', $__astroPHP_M, $t30)[1]) + $l3) & 0xFFFFFFFF); $t32 = 93; if ($t31 < 0 || $t31 + 1 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255);
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
