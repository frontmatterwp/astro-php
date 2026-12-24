<?php
namespace AstroPHP\Internal\Generated;
final class C1710 {
public static function f1710($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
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
$l15 = 0;
$l16 = 0;
$l3 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l3 + 12; $t1 = $l2; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3 + 8; $t3 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$l4 = ($l0 + 16) & 0xFFFFFFFF;
$t4 = C271::f271($l4, ($l3 + 8) & 0xFFFFFFFF);
$l12 = $t4;
do {
$t5 = $l0 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = unpack('V', $__astroPHP_M, $t5)[1];
if ($t6) { break 1; }
C1635::f1635($l3, $l0, 1, $l4, 1);
} while (false);
$l13 = __shru64($l12, 25);
$l14 = __mul64($l13, 72340172838076673);
$t7 = $l0; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l4 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l0 + 4; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l5 = unpack('V', $__astroPHP_M, $t8)[1];
$l6 = $l5 & (($l12 & 0xFFFFFFFF));
$l7 = 0;
$l8 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l9 = $l8;
$l8 = $l7;
$l10 = $l11;
do {
$l6 = $l6;
$t9 = (($l4 + $l6) & 0xFFFFFFFF); if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$l15 = unpack('P', $__astroPHP_M, $t9)[1];
$l12 = $l15 ^ $l14;
$l12 = (($l12 ^ -1) & (__add64($l12, -72340172838076673))) & -9187201950435737472;
$t10 = ($l12 === 0);
if ($t10) { break 1; }
$l12 = $l12;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$l12 = $l12;
$l11 = ($l4 - (((((((((__ctz64($l12)) & 0xFFFFFFFF)) >> (3 & 31)) + $l6) & 0xFFFFFFFF) & $l5) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t11 = (($l11 + 4294967292) & 0xFFFFFFFF); if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = ($l2 !== (unpack('V', $__astroPHP_M, $t11)[1]));
if ($t12) { break 1; }
$l7 = 1;
$t13 = (($l11 + 4294967288) & 0xFFFFFFFF); if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = C1937::f1937($l1, unpack('V', $__astroPHP_M, $t13)[1], $l2);
$t15 = ($t14 === 0);
if ($t15) { break 5; }
} while (false);
$l16 = (__add64($l12, -1)) & $l12;
$l12 = $l16;
$t16 = (((int)(($l16 === 0))) === 0);
if ($t16) { continue 1; }
break;
}
} while (false);
do {
do {
$t17 = ($l8 === 0);
if ($t17) { break 1; }
$l11 = $l10;
$l7 = 1;
break 2;
} while (false);
$l12 = $l15 & -9187201950435737472;
$l11 = ((((((__ctz64($l12)) & 0xFFFFFFFF)) >> (3 & 31)) + $l6) & 0xFFFFFFFF) & $l5;
$l7 = (int)(($l12 !== 0));
} while (false);
$l11 = $l11;
do {
do {
$l7 = $l7;
$t18 = ($l7 === 0);
if ($t18) { break 1; }
$t19 = ((($l15 & ($l15 << (1 & 63))) & -9187201950435737472) !== 0);
if ($t19) { break 2; }
} while (false);
$l8 = ($l9 + 8) & 0xFFFFFFFF;
$l6 = (($l8 + $l6) & 0xFFFFFFFF) & $l5;
$l11 = $l11;
$l7 = $l7;
$l8 = $l8;
continue 2;
} while (false);
break;
}
$l6 = $l11;
do {
$t20 = (($l4 + $l11) & 0xFFFFFFFF); if ($t20 < 0 || $t20 + 1 > $__astroPHP_N) __oob($t20);
$t21 = (__s32((__s8_32(ord($__astroPHP_M[$t20])))) < __s32(0));
if ($t21) { break 1; }
$t22 = $l4; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
$l6 = (((__ctz64(((unpack('P', $__astroPHP_M, $t22)[1]) & -9187201950435737472))) & 0xFFFFFFFF)) >> (3 & 31);
} while (false);
$l6 = $l6;
$l11 = ($l4 + $l6) & 0xFFFFFFFF;
$t23 = $l11; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$l7 = ord($__astroPHP_M[$t23]);
$l8 = ($l13 & 0xFFFFFFFF);
$t24 = $l11; $t25 = $l8; if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255);
$t26 = (((($l4 + ((($l6 + 4294967288) & 0xFFFFFFFF) & $l5)) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t27 = $l8; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255);
$t28 = $l0 + 12; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$t29 = $l0 + 12; $t30 = ((unpack('V', $__astroPHP_M, $t28)[1]) + 1) & 0xFFFFFFFF; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l0 + 8; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = $l0 + 8; $t33 = ((unpack('V', $__astroPHP_M, $t31)[1]) - ($l7 & 1)) & 0xFFFFFFFF; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$l0 = ($l4 - (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t34 = (($l0 + 4294967292) & 0xFFFFFFFF); $t35 = $l2; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = (($l0 + 4294967288) & 0xFFFFFFFF); $t37 = $l1; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$l7 = 0;
} while (false);
$__astroPHP_G0 = ($l3 + 16) & 0xFFFFFFFF;
return $l7;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
