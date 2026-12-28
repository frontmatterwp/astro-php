<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2390 {
public static function f2390($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
do {
$t0 = C2391::f2391($l0, $l1, $l2);
$l2 = $t0 & 255;
$t1 = ($l2 === 2);
if ($t1) { break 1; }
C7226::f7226($l2 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
