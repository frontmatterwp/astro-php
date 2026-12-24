<?php
namespace AstroPHP\Internal\Generated;
final class C448 {
public static function f448($l0, $l1) {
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
$l10 = 0;
$l11 = 0;
$l12 = 0;
do {
do {
$t0 = $l0 + 12; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = unpack('V', $__astroPHP_M, $t0)[1];
if ($t1) { break 1; }
$l0 = 0;
break 2;
} while (false);
$t2 = C271::f271(($l0 + 20) & 0xFFFFFFFF, $l1);
$l2 = $t2;
$l3 = __mul64((__shru64($l2, 25)), 72340172838076673);
$t3 = $l1; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l7 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l1 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l8 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l0; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l1 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l0 + 4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l9 = unpack('V', $__astroPHP_M, $t6)[1];
$l0 = $l9 & (($l2 & 0xFFFFFFFF));
$l10 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l11 = $l10;
do {
$l0 = $l0;
$t7 = (($l1 + $l0) & 0xFFFFFFFF); if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$l4 = unpack('P', $__astroPHP_M, $t7)[1];
$l2 = $l4 ^ $l3;
$l2 = (($l2 ^ -1) & (__add64($l2, -72340172838076673))) & -9187201950435737472;
$t8 = ($l2 === 0);
if ($t8) { break 1; }
$l5 = (__add64($l2, -128)) & $l2;
$l6 = $l2;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = $l5;
do {
$l10 = ($l1 - (((((((((__ctz64($l6)) & 0xFFFFFFFF)) >> (3 & 31)) + $l0) & 0xFFFFFFFF) & $l9) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t9 = (($l10 + 4294967284) & 0xFFFFFFFF); if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = ($l8 !== (unpack('V', $__astroPHP_M, $t9)[1]));
if ($t10) { break 1; }
$l12 = ($l10 + 4294967280) & 0xFFFFFFFF;
$l10 = $l12;
$t11 = $l12; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = C1937::f1937($l7, unpack('V', $__astroPHP_M, $t11)[1], $l8);
$t13 = ($t12 === 0);
if ($t13) { break 5; }
} while (false);
$l5 = (__add64($l2, -1)) & $l2;
$l6 = $l2;
$t14 = ($l2 !== 0);
if ($t14) { continue 1; }
break;
}
} while (false);
$l10 = 0;
$t15 = ((($l4 & ($l4 << (1 & 63))) & -9187201950435737472) !== 0);
if ($t15) { break 2; }
$l10 = ($l11 + 8) & 0xFFFFFFFF;
$l0 = (($l10 + $l0) & 0xFFFFFFFF) & $l9;
$l10 = $l10;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l0 = $l10;
$l0 = ($l0) ? (($l0 + 8) & 0xFFFFFFFF) : 0;
} while (false);
do {
$l0 = $l0;
$t16 = $l0;
if ($t16) { break 1; }
C1903::f1903(1101367, 22, 1079764);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
