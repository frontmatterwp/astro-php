<?php
namespace AstroPHP\Internal\Generated;
final class C1629 {
public static function f1629($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
do {
$t0 = $l0 + 12; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = unpack('V', $__astroPHP_M, $t0)[1];
if ($t1) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$t2 = C1796::f1796(($l0 + 16) & 0xFFFFFFFF);
$t3 = $l1; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l2 = unpack('V', $__astroPHP_M, $t3)[1];
$l1 = __mul32((($t2 + $l2) & 0xFFFFFFFF), 2480367069);
$l3 = (__rotl32($l1, 15)) ^ $l1;
$l6 = __mul64((($l3 >> (25 & 31))), 72340172838076673);
$t4 = $l0; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l1 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l0 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l0 = unpack('V', $__astroPHP_M, $t5)[1];
$l4 = 0;
$l3 = $l3;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
do {
$l3 = $l3 & $l0;
$t6 = (($l1 + $l3) & 0xFFFFFFFF); if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$l7 = unpack('P', $__astroPHP_M, $t6)[1];
$l8 = $l7 ^ $l6;
$l8 = (($l8 ^ -1) & (__add64($l8, -72340172838076673))) & -9187201950435737472;
$t7 = ($l8 === 0);
if ($t7) { break 1; }
$l8 = $l8;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$l8 = $l8;
$t8 = (((($l1 - (((((((((__ctz64($l8)) & 0xFFFFFFFF)) >> (3 & 31)) + $l3) & 0xFFFFFFFF) & $l0) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF); if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = ($l2 !== (unpack('V', $__astroPHP_M, $t8)[1]));
if ($t9) { break 1; }
$s0 = 1;
return $s0;
} while (false);
$l9 = (__add64($l8, -1)) & $l8;
$l8 = $l9;
$t10 = (((int)(($l9 === 0))) === 0);
if ($t10) { continue 1; }
break;
}
} while (false);
do {
$t11 = ((($l7 & ($l7 << (1 & 63))) & -9187201950435737472) === 0);
if ($t11) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$l5 = ($l4 + 8) & 0xFFFFFFFF;
$l4 = $l5;
$l3 = ($l3 + $l5) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
