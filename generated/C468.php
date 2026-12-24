<?php
namespace AstroPHP\Internal\Generated;
final class C468 {
public static function f468($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l4 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
do {
do {
do {
do {
do {
do {
do {
$t0 = (($l3 & 65536) !== 0);
if ($t0) { break 1; }
$t1 = $l1 + 52; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = $l1 + 48; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l5 = unpack('V', $__astroPHP_M, $t2)[1];
$l6 = ((unpack('V', $__astroPHP_M, $t1)[1]) - $l5) & 0xFFFFFFFF;
$l7 = ((__shru64($l2, 32)) & 0xFFFFFFFF);
$l8 = $l7;
$l9 = ($l2 & 0xFFFFFFFF);
$l1 = $l9;
$t3 = (((($l3 & 0xFFFFFFFF)) & 255) + 4294967136) & 0xFFFFFFFF;
if ($t3 === 0) { break 2; } elseif ($t3 === 1) { break 5; } elseif ($t3 === 2) { break 5; } elseif ($t3 === 3) { break 5; } elseif ($t3 === 4) { break 5; } elseif ($t3 === 5) { break 5; } elseif ($t3 === 6) { break 4; } else { break 5; }
} while (false);
$t4 = $l4 + 12; $t5 = $l2; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
do {
do {
$t6 = $l1 + 12; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = unpack('V', $__astroPHP_M, $t6)[1];
if ($t7) { break 1; }
$l1 = 0;
break 2;
} while (false);
$t8 = C1641::f1641(($l1 + 16) & 0xFFFFFFFF, ($l4 + 12) & 0xFFFFFFFF);
$l3 = $t8;
$l2 = __mul64(((__shru64($l3, 25)) & 127), 72340172838076673);
$t9 = $l1; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l6 = unpack('V', $__astroPHP_M, $t9)[1];
$l8 = 0;
$t10 = $l1 + 4; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l7 = unpack('V', $__astroPHP_M, $t10)[1];
$l1 = $l7 & (($l3 & 0xFFFFFFFF));
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l10 = $l8;
do {
$l5 = $l1;
$t11 = (($l6 + $l5) & 0xFFFFFFFF); if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
$l11 = unpack('P', $__astroPHP_M, $t11)[1];
$l3 = $l11 ^ $l2;
$l3 = (($l3 ^ -1) & (__add64($l3, -72340172838076673))) & -9187201950435737472;
$t12 = ($l3 === 0);
if ($t12) { break 1; }
$l3 = $l3;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = 0;
$l3 = $l3;
$l9 = ((((((__ctz64($l3)) & 0xFFFFFFFF)) >> (3 & 31)) + $l5) & 0xFFFFFFFF) & $l7;
$l8 = $l9;
$t13 = C1727::f1727(($l4 + 12) & 0xFFFFFFFF, ((($l6 + (__mul32(((0 - $l9) & 0xFFFFFFFF), 12))) & 0xFFFFFFFF) + 4294967284) & 0xFFFFFFFF);
$t14 = $t13;
if ($t14) { break 4; }
$l12 = (__add64($l3, -1)) & $l3;
$l3 = $l12;
$t15 = (((int)(($l12 === 0))) === 0);
if ($t15) { continue 1; }
break;
}
} while (false);
$l1 = 1;
$t16 = (((int)(((($l11 & ($l11 << (1 & 63))) & -9187201950435737472) === 0))) === 0);
if ($t16) { break 2; }
$l1 = ($l10 + 8) & 0xFFFFFFFF;
$l8 = $l1;
$l1 = (($l5 + $l1) & 0xFFFFFFFF) & $l7;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = $l1;
$l1 = ($l1) ? 0 : (((($l1) ? 0 : (($l6 + (__mul32(((0 - $l8) & 0xFFFFFFFF), 12))) & 0xFFFFFFFF)) + 4294967288) & 0xFFFFFFFF);
} while (false);
$l1 = $l1;
$t17 = ($l1 === 0);
if ($t17) { break 2; }
$t18 = $l1; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l6 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = $l1 + 4; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l1 = unpack('V', $__astroPHP_M, $t19)[1];
break 5;
} while (false);
$l8 = ($l7 + 4294967295) & 0xFFFFFFFF;
$l1 = ($l9 + 1) & 0xFFFFFFFF;
break 3;
} while (false);
C1903::f1903(1101367, 22, 1081644);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = $l7;
$l1 = ($l9 + 1) & 0xFFFFFFFF;
} while (false);
$l1 = $l1;
$l8 = $l8;
$t20 = ($l8 > $l6);
if ($t20) { break 2; }
$t21 = ($l8 < $l1);
if ($t21) { break 2; }
do {
$t22 = ($l1 === $l6);
if ($t22) { break 1; }
do {
$t23 = ($l1 === 0);
if ($t23) { break 1; }
$t24 = (($l5 + $l1) & 0xFFFFFFFF); if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$t25 = (__s32((__s8_32(ord($__astroPHP_M[$t24])))) <= __s32(4294967231));
if ($t25) { break 4; }
} while (false);
$t26 = ($l8 === $l6);
if ($t26) { break 1; }
$t27 = (($l5 + $l8) & 0xFFFFFFFF); if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$t28 = (__s32((__s8_32(ord($__astroPHP_M[$t27])))) <= __s32(4294967231));
if ($t28) { break 3; }
} while (false);
$l6 = ($l5 + $l1) & 0xFFFFFFFF;
$l1 = ($l8 - $l1) & 0xFFFFFFFF;
} while (false);
$t29 = $l0 + 4; $t30 = $l1; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l0; $t32 = $l6; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$__astroPHP_G0 = ($l4 + 16) & 0xFFFFFFFF;
return;
} while (false);
C1898::f1898($l5, $l6, $l1, $l8, 1081628);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
