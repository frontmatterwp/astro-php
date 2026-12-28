<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9662 {
public static function f9662($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t0 = ($l1 === 0);
if ($t0) { break 2; }
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
C9630::f9630($l0);
$l0 = ($l0 + 24) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
