<?php
namespace AstroPHP\Internal\Generated;
final class C937 {
public static function f937($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0.0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
C1926::f1926(($l2 + 8) & 0xFFFFFFFF, $l0, $l1);
do {
$t0 = $l2 + 8; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) !== 1);
if ($t1) { break 1; }
$t2 = $l2 + 9; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$t3 = $l2 + 31; $t4 = ord($__astroPHP_M[$t2]); if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255);
C1904::f1904(1079948, 43, ($l2 + 31) & 0xFFFFFFFF, 1080040, 1095936);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t5 = $l2 + 16; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$l3 = unpack('e', $__astroPHP_M, $t5)[1];
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
return $l3;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
