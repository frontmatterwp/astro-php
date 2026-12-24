<?php
namespace AstroPHP\Internal\Generated;
final class C4 {
public static function f4($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
do {
do {
do {
$t2 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l5 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l6 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = ($l5 !== $l6);
if ($t4) { break 1; }
$l3 = $l3;
break 2;
} while (false);
$t5 = $l0 + 12; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l7 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l0 + 8; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l8 = unpack('V', $__astroPHP_M, $t6)[1];
$l9 = $l5;
$l5 = (($l6 - $l5) & 0xFFFFFFFF) >> (4 & 31);
$t7 = $l1 + 8; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l0 = ((unpack('V', $__astroPHP_M, $t7)[1]) + (__mul32($l3, 20))) & 0xFFFFFFFF;
$l1 = $l3;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l1;
$l0 = $l0;
$l6 = $l5;
$l5 = $l9;
C1569::f1569(($l2 + 8) & 0xFFFFFFFF, $l5);
$t8 = $l2 + 12; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l1 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l2 + 8; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l9 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = ($l1 < $l9);
if ($t10) { break 3; }
$t11 = ($l1 > $l7);
if ($t11) { break 3; }
$t12 = (($l5 + 12) & 0xFFFFFFFF); if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$l10 = ord($__astroPHP_M[$t12]);
do {
$t13 = ($l9 === $l7);
if ($t13) { break 1; }
do {
$t14 = ($l9 === 0);
if ($t14) { break 1; }
$t15 = (($l8 + $l9) & 0xFFFFFFFF); if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$t16 = (__s32((__s8_32(ord($__astroPHP_M[$t15])))) <= __s32(4294967231));
if ($t16) { break 5; }
} while (false);
$t17 = ($l1 === $l7);
if ($t17) { break 1; }
$t18 = (($l8 + $l1) & 0xFFFFFFFF); if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$t19 = (__s32((__s8_32(ord($__astroPHP_M[$t18])))) <= __s32(4294967231));
if ($t19) { break 4; }
} while (false);
$t20 = $l5; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
$l11 = unpack('P', $__astroPHP_M, $t20)[1];
$t21 = (($l0 + 4) & 0xFFFFFFFF); $t22 = ($l1 - $l9) & 0xFFFFFFFF; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = (($l0 + 16) & 0xFFFFFFFF); $t24 = $l10; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255);
$t25 = (($l0 + 8) & 0xFFFFFFFF); $t26 = $l11; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
__st64($__astroPHP_M, $t25, $t26);
$t27 = $l0; $t28 = ($l8 + $l9) & 0xFFFFFFFF; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$l9 = ($l5 + 16) & 0xFFFFFFFF;
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
$l5 = $l6;
$l0 = ($l0 + 20) & 0xFFFFFFFF;
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$l1 = $l3;
$l3 = $l3;
$t29 = $l6;
if ($t29) { continue 1; }
break;
}
} while (false);
$t30 = $l4; $t31 = $l3; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
C1898::f1898($l8, $l7, $l9, $l1, 1060348);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
