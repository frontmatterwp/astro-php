<?php
namespace AstroPHP\Internal\Generated;
final class C1756 {
public static function f1756($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
do {
do {
$t0 = $l3;
if ($t0) { break 1; }
$t1 = $l0 + 8; $t2 = 0; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0; $t4 = 4294967296; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
__st64($__astroPHP_M, $t3, $t4);
break 2;
} while (false);
do {
do {
$l7 = __mul64($l2, $l3);
$t5 = ((__shru64($l7, 32)) & 0xFFFFFFFF);
if ($t5) { break 1; }
$l5 = ($l7 & 0xFFFFFFFF);
C114::f114(($l4 + 20) & 0xFFFFFFFF, $l5, 0, 1, 1);
$t6 = $l4 + 24; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l6 = unpack('V', $__astroPHP_M, $t6)[1];
do {
$t7 = $l4 + 20; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = ((unpack('V', $__astroPHP_M, $t7)[1]) === 1);
if ($t8) { break 1; }
$t9 = $l4 + 16; $t10 = 0; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l4 + 28; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = $l4 + 12; $t13 = unpack('V', $__astroPHP_M, $t11)[1]; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l4 + 8; $t15 = $l6; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
C1782::f1782(($l4 + 8) & 0xFFFFFFFF, $l1, ($l1 + $l2) & 0xFFFFFFFF);
do {
$l3 = $l3 >> (1 & 31);
$t16 = ($l3 === 0);
if ($t16) { break 1; }
$l3 = $l3;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
do {
$t17 = $l4 + 16; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l2 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = ($l2 === 0);
if ($t18) { break 1; }
$t19 = $l4 + 12; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l1 = unpack('V', $__astroPHP_M, $t19)[1];
__copy($__astroPHP_M, ($l1 + $l2) & 0xFFFFFFFF, $l1, $l2);
} while (false);
$t20 = $l4 + 16; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = $l4 + 16; $t22 = ((unpack('V', $__astroPHP_M, $t20)[1]) << (1 & 31)) & 0xFFFFFFFF; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$l2 = $l3 >> (1 & 31);
$l3 = $l2;
$t23 = $l2;
if ($t23) { continue 1; }
break;
}
} while (false);
$t24 = $l4 + 16; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l3 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = ($l5 === $l3);
if ($t25) { break 3; }
do {
$l2 = ($l5 - $l3) & 0xFFFFFFFF;
$t26 = ($l2 === 0);
if ($t26) { break 1; }
$t27 = $l4 + 12; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l1 = unpack('V', $__astroPHP_M, $t27)[1];
__copy($__astroPHP_M, ($l1 + $l3) & 0xFFFFFFFF, $l1, $l2);
} while (false);
$t28 = $l4 + 16; $t29 = $l5; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
break 3;
} while (false);
$t30 = $l4 + 28; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
C1851::f1851($l6, unpack('V', $__astroPHP_M, $t30)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1903::f1903(1139472, 17, 1139492);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t31 = $l4 + 16; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = $l0 + 8; $t33 = unpack('V', $__astroPHP_M, $t31)[1]; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l4 + 8; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
$t35 = $l0; $t36 = unpack('P', $__astroPHP_M, $t34)[1]; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
__st64($__astroPHP_M, $t35, $t36);
} while (false);
$__astroPHP_G0 = ($l4 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
