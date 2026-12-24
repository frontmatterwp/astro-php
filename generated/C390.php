<?php
namespace AstroPHP\Internal\Generated;
final class C390 {
public static function f390($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
do {
$t0 = C175::f175($l0, $l1, $l2);
$l2 = $t0 & 255;
$t1 = ($l2 === 2);
if ($t1) { break 1; }
C1790::f1790($l2 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
