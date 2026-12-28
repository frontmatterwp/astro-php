<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9656 {
public static function f9656($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l0 = ($l0 + 16) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t0 = ($l1 === 0);
if ($t0) { break 2; }
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
C9375::f9375($l0);
$l0 = ($l0 + 48) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
