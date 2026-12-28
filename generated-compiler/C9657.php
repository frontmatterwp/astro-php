<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9657 {
public static function f9657($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l0 = ($l0 + 12) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t0 = ($l1 === 0);
if ($t0) { break 2; }
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
C7468::f7468($l0);
$l0 = ($l0 + 28) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
