<?php
namespace AstroPHP\Internal\Generated;
final class C1810 {
public static function f1810($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = 0 + 1173760; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l0 = unpack('V', $__astroPHP_M, $t2)[1];
(__indirect(($l0) ? $l0 : 127, 'I32,I32->'))(unpack('V', $__astroPHP_M, $t0)[1], unpack('V', $__astroPHP_M, $t1)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
