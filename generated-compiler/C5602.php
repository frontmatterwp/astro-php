<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5602 {
public static function f5602($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
do {
$t0 = C5603::f5603($l0, $l1, $l2);
$t1 = (($t0 & 255) === 2);
if ($t1) { break 1; }
C7226::f7226(1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
