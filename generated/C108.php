<?php
namespace AstroPHP\Internal\Generated;
final class C108 {
public static function f108($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$t0 = $l0; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l1 = unpack('P', $__astroPHP_M, $t0)[1];
C87::f87();
do {
$t1 = C83::f83(20, 4);
$l0 = $t1;
$t2 = $l0;
if ($t2) { break 1; }
C1855::f1855(4, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t3 = $l0 + 12; $t4 = 0; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
__st64($__astroPHP_M, $t3, $t4);
$t5 = $l0 + 4; $t6 = $l1; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
__st64($__astroPHP_M, $t5, $t6);
$t7 = $l0; $t8 = 1; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
