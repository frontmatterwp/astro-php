<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5897 {
public static function f5897($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
do {
$t0 = ($l3 === $l2);
if ($t0) { break 1; }
$l3 = ($l3 - $l2) & 0xFFFFFFFF;
$l2 = ($l0 + (__mul32($l2, 24))) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t1 = ($l3 === 0);
if ($t1) { break 2; }
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
C5387::f5387($l2);
$l2 = ($l2 + 24) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
