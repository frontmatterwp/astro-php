<?php
namespace AstroPHP\Internal\Generated;
final class C1847 {
public static function f1847($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
do {
$t0 = ($l1 === 0);
if ($t0) { break 1; }
C1871::f1871(1151404, 57, 1151432);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1 = $l0; $t2 = 0; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
