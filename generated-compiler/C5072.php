<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5072 {
public static function f5072($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
do {
$t0 = ($l1 === $l2);
if ($t0) { break 1; }
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C5073::f5073($l1, $l0);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$t1 = ($l1 === $l2);
if ($t1) { break 2; }
C5074::f5074($l0, 44);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
