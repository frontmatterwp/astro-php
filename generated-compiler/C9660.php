<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9660 {
public static function f9660($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t0 = ($l1 === 0);
if ($t0) { break 2; }
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
C9310::f9310($l0);
$l0 = ($l0 + 68) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
