<?php
namespace AstroPHP\Internal\Generated;
final class C1741 {
public static function f1741($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
do {
$t0 = ($l2 < $l1);
if ($t0) { break 1; }
$t1 = ($l2 > $l4);
if ($t1) { break 1; }
do {
$t2 = ($l1 === $l4);
if ($t2) { break 1; }
do {
$t3 = ($l1 === 0);
if ($t3) { break 1; }
$t4 = (($l3 + $l1) & 0xFFFFFFFF); if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$t5 = (__s32((__s8_32(ord($__astroPHP_M[$t4])))) <= __s32(4294967231));
if ($t5) { break 3; }
} while (false);
$t6 = ($l2 === $l4);
if ($t6) { break 1; }
$t7 = (($l3 + $l2) & 0xFFFFFFFF); if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$t8 = (__s32((__s8_32(ord($__astroPHP_M[$t7])))) <= __s32(4294967231));
if ($t8) { break 2; }
} while (false);
$t9 = $l0 + 4; $t10 = ($l2 - $l1) & 0xFFFFFFFF; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0; $t12 = ($l3 + $l1) & 0xFFFFFFFF; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
return;
} while (false);
C1898::f1898($l3, $l4, $l1, $l2, 1139456);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
