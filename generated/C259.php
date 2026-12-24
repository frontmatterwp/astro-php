<?php
namespace AstroPHP\Internal\Generated;
final class C259 {
public static function f259($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l4 = __mul64(((__shru64($l2, 25)) & 127), 72340172838076673);
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l7 = unpack('V', $__astroPHP_M, $t0)[1];
$l8 = 0;
$t1 = $l1 + 4; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l9 = unpack('V', $__astroPHP_M, $t1)[1];
$l10 = $l9 & (($l2 & 0xFFFFFFFF));
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l11 = $l8;
do {
$l10 = $l10;
$t2 = (($l7 + $l10) & 0xFFFFFFFF); if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
$l5 = unpack('P', $__astroPHP_M, $t2)[1];
$l2 = $l5 ^ $l4;
$l2 = (($l2 ^ -1) & (__add64($l2, -72340172838076673))) & -9187201950435737472;
$t3 = ($l2 === 0);
if ($t3) { break 1; }
$l2 = $l2;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = $l2;
$l8 = ((((((__ctz64($l2)) & 0xFFFFFFFF)) >> (3 & 31)) + $l10) & 0xFFFFFFFF) & $l9;
$t4 = C1727::f1727($l3, ((($l7 + (__mul32(((0 - $l8) & 0xFFFFFFFF), 36))) & 0xFFFFFFFF) + 4294967260) & 0xFFFFFFFF);
$t5 = $t4;
if ($t5) { break 4; }
$l6 = (__add64($l2, -1)) & $l2;
$l2 = $l6;
$t6 = (((int)(($l6 === 0))) === 0);
if ($t6) { continue 1; }
break;
}
} while (false);
$t7 = (((int)(((($l5 & ($l5 << (1 & 63))) & -9187201950435737472) === 0))) === 0);
if ($t7) { break 3; }
$l11 = ($l11 + 8) & 0xFFFFFFFF;
$l8 = $l11;
$l10 = (($l10 + $l11) & 0xFFFFFFFF) & $l9;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = ($l7 + (__mul32(((0 - $l8) & 0xFFFFFFFF), 36))) & 0xFFFFFFFF;
$l10 = 128;
do {
$l8 = __divs32((__mul32($l8, 36)), 36);
$l11 = ($l7 + $l8) & 0xFFFFFFFF;
$t8 = $l11; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$l2 = unpack('P', $__astroPHP_M, $t8)[1];
$l7 = ($l7 + ((($l8 + 4294967288) & 0xFFFFFFFF) & $l9)) & 0xFFFFFFFF;
$t9 = $l7; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$t10 = (((__ctz64((($l2 & ($l2 << (1 & 63))) & -9187201950435737472))) & 0xFFFFFFFF)) >> (3 & 31);
$l2 = unpack('P', $__astroPHP_M, $t9)[1];
$t11 = ((($t10 + ((((__clz64((($l2 & ($l2 << (1 & 63))) & -9187201950435737472))) & 0xFFFFFFFF)) >> (3 & 31))) & 0xFFFFFFFF) > 7);
if ($t11) { break 1; }
$t12 = $l1 + 8; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = $l1 + 8; $t14 = ((unpack('V', $__astroPHP_M, $t12)[1]) + 1) & 0xFFFFFFFF; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$l10 = 255;
} while (false);
$l9 = $l10;
$t15 = $l11; $t16 = $l9; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255);
$t17 = (($l7 + 8) & 0xFFFFFFFF); $t18 = $l9; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255);
$t19 = $l1 + 12; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = $l1 + 12; $t21 = ((unpack('V', $__astroPHP_M, $t19)[1]) + 4294967295) & 0xFFFFFFFF; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$l1 = ($l3 + 4294967260) & 0xFFFFFFFF;
$t22 = $l1; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
$t23 = $l0; $t24 = unpack('P', $__astroPHP_M, $t22)[1]; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
__st64($__astroPHP_M, $t23, $t24);
$t25 = $l1 + 8; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
$t26 = $l0 + 8; $t27 = unpack('P', $__astroPHP_M, $t25)[1]; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
__st64($__astroPHP_M, $t26, $t27);
$t28 = $l1 + 16; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
$t29 = $l0 + 16; $t30 = unpack('P', $__astroPHP_M, $t28)[1]; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
__st64($__astroPHP_M, $t29, $t30);
$t31 = $l1 + 24; if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
$t32 = $l0 + 24; $t33 = unpack('P', $__astroPHP_M, $t31)[1]; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
__st64($__astroPHP_M, $t32, $t33);
$t34 = $l1 + 32; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = $l0 + 32; $t36 = unpack('V', $__astroPHP_M, $t34)[1]; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
return;
} while (false);
$t37 = $l0 + 32; $t38 = 255; if ($t37 < 0 || $t37 + 1 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
