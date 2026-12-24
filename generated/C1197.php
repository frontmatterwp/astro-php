<?php
namespace AstroPHP\Internal\Generated;
final class C1197 {
public static function f1197($l0, $l1) {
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
C1198::f1198(($l2 + 12) & 0xFFFFFFFF, $l1);
$l0 = (int)(($l3 === 1));
$t13 = $l0;
if ($t13) { break 1; }
$t14 = ($l3 << (5 & 31)) & 0xFFFFFFFF;
$l3 = ($l0) ? 0 : 32;
$l0 = ($t14 - $l3) & 0xFFFFFFFF;
$l5 = ($l4 + 32) & 0xFFFFFFFF;
$l4 = ($l5 + $l3) & 0xFFFFFFFF;
$l3 = $l5;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l3;
$l3 = $l4;
$l4 = $l0;
do {
do {
$t15 = $l1 + 8; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l0 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = $l1; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = ($l0 !== (unpack('V', $__astroPHP_M, $t16)[1]));
if ($t17) { break 1; }
C1804::f1804($l1, 44);
break 2;
} while (false);
$t18 = $l1 + 8; $t19 = ($l0 + 1) & 0xFFFFFFFF; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l1 + 4; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = (((unpack('V', $__astroPHP_M, $t20)[1]) + $l0) & 0xFFFFFFFF); $t22 = 44; if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255);
} while (false);
$t23 = $l2 + 12; $t24 = $l5; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
C1198::f1198(($l2 + 12) & 0xFFFFFFFF, $l1);
$l5 = ($l4 + 4294967264) & 0xFFFFFFFF;
$l0 = $l5;
$l4 = ($l3 + 32) & 0xFFFFFFFF;
$l3 = $l3;
$t25 = $l5;
if ($t25) { continue 1; }
break;
}
} while (false);
do {
do {
$t26 = $l1 + 8; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l3 = unpack('V', $__astroPHP_M, $t26)[1];
$t27 = $l1; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = ($l3 !== (unpack('V', $__astroPHP_M, $t27)[1]));
if ($t28) { break 1; }
C1804::f1804($l1, 93);
break 2;
} while (false);
$t29 = $l1 + 8; $t30 = ($l3 + 1) & 0xFFFFFFFF; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l1 + 4; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = (((unpack('V', $__astroPHP_M, $t31)[1]) + $l3) & 0xFFFFFFFF); $t33 = 93; if ($t32 < 0 || $t32 + 1 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255);
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
