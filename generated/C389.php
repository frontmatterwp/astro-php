<?php
namespace AstroPHP\Internal\Generated;
final class C389 {
public static function f389($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = 1;
do {
do {
$l1 = ($l2 + $l1) & 0xFFFFFFFF;
$t0 = ($l1 < $l2);
if ($t0) { break 1; }
$t1 = $l0 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
$l2 = ($l4 << (1 & 31)) & 0xFFFFFFFF;
$l2 = (($l2 > $l1)) ? $l2 : $l1;
$l5 = (int)(($l2 > 107374182));
$l1 = ($l5) ? 1 : (__mul32($l2, 20));
do {
$t2 = ($l2 < 107374183);
if ($t2) { break 1; }
$s0 = $l1;
return $s0;
} while (false);
$l3 = 1;
$t3 = (__s32($l1) < __s32(0));
if ($t3) { break 1; }
$l5 = ($l5) ? 0 : 4;
do {
do {
$t4 = ($l4 === 0);
if ($t4) { break 1; }
$t5 = $l0 + 12; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l0; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = C1640::f1640(unpack('V', $__astroPHP_M, $t5)[1], unpack('V', $__astroPHP_M, $t6)[1], 4, __mul32($l4, 20), $l5, $l1);
$l3 = $t7;
break 2;
} while (false);
$l3 = 0;
do {
$t8 = $l0 + 12; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l6 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l6 + 8; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l4 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = $l4 + 16; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l7 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = ($l1 > $l7);
if ($t11) { break 1; }
$l3 = 0;
$l7 = (($l7 - $l1) & 0xFFFFFFFF) & ((0 - $l5) & 0xFFFFFFFF);
$t12 = $l4; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = ($l7 < (unpack('V', $__astroPHP_M, $t12)[1]));
if ($t13) { break 1; }
$t14 = $l4 + 16; $t15 = $l7; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$l3 = $l7;
} while (false);
$l4 = $l3;
$l3 = $l4;
do {
$t16 = $l4;
if ($t16) { break 1; }
$t17 = C1786::f1786($l6, $l5, $l1);
$l3 = $t17;
} while (false);
$l1 = $l3;
$l3 = $l1;
$t18 = ($l1 === 0);
if ($t18) { break 3; }
} while (false);
$t19 = $l0 + 8; $t20 = $l2; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l0; $t22 = $l3; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$l3 = 2;
} while (false);
$s0 = $l3;
return $s0;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
