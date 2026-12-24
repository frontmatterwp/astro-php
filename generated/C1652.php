<?php
namespace AstroPHP\Internal\Generated;
final class C1652 {
public static function f1652($l0, $l1) {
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
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$l3 = ($l0 + 16) & 0xFFFFFFFF;
$t0 = C1796::f1796($l3);
$l4 = __mul32((($t0 + $l1) & 0xFFFFFFFF), 2480367069);
$l5 = (__rotl32($l4, 15)) ^ $l4;
do {
$t1 = $l0 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = unpack('V', $__astroPHP_M, $t1)[1];
if ($t2) { break 1; }
C1638::f1638(($l2 + 8) & 0xFFFFFFFF, $l0, 1, $l3, 1);
} while (false);
$l6 = $l5 >> (25 & 31);
$l11 = __mul64($l6, 72340172838076673);
$t3 = $l0; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l4 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l0 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l3 = unpack('V', $__astroPHP_M, $t4)[1];
$l5 = $l3 & $l5;
$l7 = 0;
$l8 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l8 = $l8;
$l7 = $l7;
$l9 = $l10;
do {
$l5 = $l5;
$t5 = (($l4 + $l5) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$l12 = unpack('P', $__astroPHP_M, $t5)[1];
$l13 = $l12 ^ $l11;
$l13 = (($l13 ^ -1) & (__add64($l13, -72340172838076673))) & -9187201950435737472;
$t6 = ($l13 === 0);
if ($t6) { break 1; }
$l13 = $l13;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l10 = 1;
$l13 = $l13;
$t7 = (((($l4 - (((((((((__ctz64($l13)) & 0xFFFFFFFF)) >> (3 & 31)) + $l5) & 0xFFFFFFFF) & $l3) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF); if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = ($l1 === (unpack('V', $__astroPHP_M, $t7)[1]));
if ($t8) { break 4; }
$l14 = (__add64($l13, -1)) & $l13;
$l13 = $l14;
$t9 = (((int)(($l14 === 0))) === 0);
if ($t9) { continue 1; }
break;
}
} while (false);
do {
do {
$t10 = ($l7 === 0);
if ($t10) { break 1; }
$l10 = $l9;
$l7 = 1;
break 2;
} while (false);
$l13 = $l12 & -9187201950435737472;
$l10 = ((((((__ctz64($l13)) & 0xFFFFFFFF)) >> (3 & 31)) + $l5) & 0xFFFFFFFF) & $l3;
$l7 = (int)(($l13 !== 0));
} while (false);
$l10 = $l10;
do {
do {
$l7 = $l7;
$t11 = ($l7 === 0);
if ($t11) { break 1; }
$t12 = ((($l12 & ($l12 << (1 & 63))) & -9187201950435737472) !== 0);
if ($t12) { break 2; }
} while (false);
$l8 = ($l8 + 8) & 0xFFFFFFFF;
$l5 = (($l8 + $l5) & 0xFFFFFFFF) & $l3;
$l10 = $l10;
$l7 = $l7;
$l8 = $l8;
continue 2;
} while (false);
break;
}
$l5 = $l10;
do {
$t13 = (($l4 + $l10) & 0xFFFFFFFF); if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$t14 = (__s32((__s8_32(ord($__astroPHP_M[$t13])))) < __s32(0));
if ($t14) { break 1; }
$t15 = $l4; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
$l5 = (((__ctz64(((unpack('P', $__astroPHP_M, $t15)[1]) & -9187201950435737472))) & 0xFFFFFFFF)) >> (3 & 31);
} while (false);
$l5 = $l5;
$l10 = ($l4 + $l5) & 0xFFFFFFFF;
$t16 = $l10; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$l7 = ord($__astroPHP_M[$t16]);
$t17 = $l10; $t18 = $l6; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255);
$t19 = (((($l4 + ((($l5 + 4294967288) & 0xFFFFFFFF) & $l3)) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t20 = $l6; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255);
$t21 = $l0 + 12; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = $l0 + 12; $t23 = ((unpack('V', $__astroPHP_M, $t21)[1]) + 1) & 0xFFFFFFFF; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l0 + 8; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = $l0 + 8; $t26 = ((unpack('V', $__astroPHP_M, $t24)[1]) - ($l7 & 1)) & 0xFFFFFFFF; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = (((($l4 - (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF); $t28 = $l1; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$l10 = 0;
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l10;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
