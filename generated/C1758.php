<?php
namespace AstroPHP\Internal\Generated;
final class C1758 {
public static function f1758($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
do {
$t0 = ($l1 !== $l3);
if ($t0) { break 1; }
do {
$t1 = ($l1 === 0);
if ($t1) { break 1; }
__copy($__astroPHP_M, $l0, $l2, $l1);
} while (false);
return;
} while (false);
C1920::f1920($l1, $l3, $l4);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
