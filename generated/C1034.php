<?php
namespace AstroPHP\Internal\Generated;
final class C1034 {
public static function f1034($l0, $l1) {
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
$t0 = $l1 + 92; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = C1750::f1750(unpack('V', $__astroPHP_M, $t0)[1]);
$t2 = $t1;
if ($t2) { break 1; }
$t3 = C1566::f1566($l1);
} while (false);
do {
$t4 = $l1 + 40; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = ((unpack('V', $__astroPHP_M, $t4)[1]) === 0);
if ($t5) { break 1; }
do {
$t6 = $l1 + 32; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l3 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = ($l3 === 0);
if ($t7) { break 1; }
do {
$t8 = $l0 + 8; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t8)[1])) & 0xFFFFFFFF;
$t9 = $l0 + 12; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = ($l3 < (unpack('V', $__astroPHP_M, $t9)[1]));
if ($t10) { break 1; }
C1028::f1028($l0, ($l1 + 32) & 0xFFFFFFFF);
break 2;
} while (false);
$t11 = $l0 + 16; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = $l1 + 32; $t13 = ((unpack('V', $__astroPHP_M, $t11)[1]) + $l3) & 0xFFFFFFFF; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
} while (false);
$t14 = $l1 + 36; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l3 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = ($l3 === 0);
if ($t15) { break 1; }
do {
$t16 = $l0 + 8; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t16)[1])) & 0xFFFFFFFF;
$t17 = $l0 + 12; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = ($l3 < (unpack('V', $__astroPHP_M, $t17)[1]));
if ($t18) { break 1; }
C1028::f1028($l0, ($l1 + 36) & 0xFFFFFFFF);
break 2;
} while (false);
$t19 = $l0 + 16; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = $l1 + 36; $t21 = ((unpack('V', $__astroPHP_M, $t19)[1]) + $l3) & 0xFFFFFFFF; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
} while (false);
do {
$t22 = $l1 + 56; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l3 = unpack('V', $__astroPHP_M, $t22)[1];
$t23 = ($l3 === 0);
if ($t23) { break 1; }
$l3 = __mul32($l3, 52);
$t24 = $l1 + 52; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l4 = unpack('V', $__astroPHP_M, $t24)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
C1035::f1035($l0, $l4);
$l5 = ($l3 + 4294967244) & 0xFFFFFFFF;
$l3 = $l5;
$l4 = ($l4 + 52) & 0xFFFFFFFF;
$t25 = $l5;
if ($t25) { continue 1; }
break;
}
} while (false);
C1615::f1615(($l2 + 8) & 0xFFFFFFFF, ($l1 + 68) & 0xFFFFFFFF);
do {
$t26 = $l2 + 12; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l3 = unpack('V', $__astroPHP_M, $t26)[1];
$t27 = ($l3 === 0);
if ($t27) { break 1; }
$l3 = ($l3 << (3 & 31)) & 0xFFFFFFFF;
$t28 = $l2 + 8; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l4 = unpack('V', $__astroPHP_M, $t28)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
C1036::f1036($l0, $l4);
$l5 = ($l3 + 4294967288) & 0xFFFFFFFF;
$l3 = $l5;
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$t29 = $l5;
if ($t29) { continue 1; }
break;
}
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
