<?php
namespace AstroPHP\Internal\Generated;
final class C472 {
public static function f472($l0, $l1, $l2) {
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
$l3 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l3 + 12; $t1 = $l2; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
do {
do {
$t2 = $l1 + 28; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = unpack('V', $__astroPHP_M, $t2)[1];
if ($t3) { break 1; }
$l1 = 0;
break 2;
} while (false);
$t4 = C1641::f1641(($l1 + 32) & 0xFFFFFFFF, ($l3 + 12) & 0xFFFFFFFF);
$l9 = $t4;
$l10 = __mul64(((__shru64($l9, 25)) & 127), 72340172838076673);
$t5 = $l1 + 16; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l2 = unpack('V', $__astroPHP_M, $t5)[1];
$l4 = 0;
$t6 = $l1 + 20; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l5 = unpack('V', $__astroPHP_M, $t6)[1];
$l1 = $l5 & (($l9 & 0xFFFFFFFF));
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = $l4;
do {
$l7 = $l1;
$t7 = (($l2 + $l7) & 0xFFFFFFFF); if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$l11 = unpack('P', $__astroPHP_M, $t7)[1];
$l9 = $l11 ^ $l10;
$l9 = (($l9 ^ -1) & (__add64($l9, -72340172838076673))) & -9187201950435737472;
$t8 = ($l9 === 0);
if ($t8) { break 1; }
$l9 = $l9;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = 0;
$l9 = $l9;
$l8 = ((((((__ctz64($l9)) & 0xFFFFFFFF)) >> (3 & 31)) + $l7) & 0xFFFFFFFF) & $l5;
$l4 = $l8;
$t9 = C1727::f1727(($l3 + 12) & 0xFFFFFFFF, ((($l2 + (__mul32(((0 - $l8) & 0xFFFFFFFF), 12))) & 0xFFFFFFFF) + 4294967284) & 0xFFFFFFFF);
$t10 = $t9;
if ($t10) { break 4; }
$l12 = (__add64($l9, -1)) & $l9;
$l9 = $l12;
$t11 = (((int)(($l12 === 0))) === 0);
if ($t11) { continue 1; }
break;
}
} while (false);
$l1 = 1;
$t12 = (((int)(((($l11 & ($l11 << (1 & 63))) & -9187201950435737472) === 0))) === 0);
if ($t12) { break 2; }
$l1 = ($l6 + 8) & 0xFFFFFFFF;
$l4 = $l1;
$l1 = (($l7 + $l1) & 0xFFFFFFFF) & $l5;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = $l1;
$l1 = ($l1) ? 0 : (((($l1) ? 0 : (($l2 + (__mul32(((0 - $l4) & 0xFFFFFFFF), 12))) & 0xFFFFFFFF)) + 4294967288) & 0xFFFFFFFF);
} while (false);
do {
$l1 = $l1;
$t13 = $l1;
if ($t13) { break 1; }
C1903::f1903(1101367, 22, 1081780);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t14 = $l1; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
$t15 = $l0; $t16 = unpack('P', $__astroPHP_M, $t14)[1]; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
__st64($__astroPHP_M, $t15, $t16);
$__astroPHP_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
