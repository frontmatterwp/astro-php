<?php
namespace AstroPHP\Internal\Generated;
final class C1627 {
public static function f1627($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
do {
$t0 = $l0 + 12; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = unpack('V', $__astroPHP_M, $t0)[1];
if ($t1) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$t2 = C1628::f1628(($l0 + 16) & 0xFFFFFFFF, $l1, $l2);
$l3 = $t2;
$l4 = __mul64((__shru64($l3, 25)), 72340172838076673);
$t3 = $l0; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l7 = unpack('V', $__astroPHP_M, $t3)[1];
$l8 = 0;
$t4 = $l0 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l9 = unpack('V', $__astroPHP_M, $t4)[1];
$l0 = $l9 & (($l3 & 0xFFFFFFFF));
while (true) {
\AstroPHP\Internal\Budget::tick();
$l10 = $l8;
do {
$l0 = $l0;
$t5 = (($l7 + $l0) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$l5 = unpack('P', $__astroPHP_M, $t5)[1];
$l3 = $l5 ^ $l4;
$l3 = (($l3 ^ -1) & (__add64($l3, -72340172838076673))) & -9187201950435737472;
$t6 = ($l3 === 0);
if ($t6) { break 1; }
$l3 = $l3;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$l3 = $l3;
$l8 = ($l7 - (((((((((__ctz64($l3)) & 0xFFFFFFFF)) >> (3 & 31)) + $l0) & 0xFFFFFFFF) & $l9) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t7 = (($l8 + 4294967292) & 0xFFFFFFFF); if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = ($l2 !== (unpack('V', $__astroPHP_M, $t7)[1]));
if ($t8) { break 1; }
$t9 = (($l8 + 4294967288) & 0xFFFFFFFF); if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = C1937::f1937($l1, unpack('V', $__astroPHP_M, $t9)[1], $l2);
$t11 = $t10;
if ($t11) { break 1; }
$s0 = 1;
return $s0;
} while (false);
$l6 = (__add64($l3, -1)) & $l3;
$l3 = $l6;
$t12 = (((int)(($l6 === 0))) === 0);
if ($t12) { continue 1; }
break;
}
} while (false);
do {
$t13 = ((($l5 & ($l5 << (1 & 63))) & -9187201950435737472) === 0);
if ($t13) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$l10 = ($l10 + 8) & 0xFFFFFFFF;
$l8 = $l10;
$l0 = (($l0 + $l10) & 0xFFFFFFFF) & $l9;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
