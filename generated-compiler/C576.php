<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C576 {
public static function f576($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
do {
do {
$t0 = ((($l2 + 4294967295) & 0xFFFFFFFF) >= $l1);
if ($t0) { break 1; }
$l1 = __mul32($l1, 28);
$l2 = __mul32($l2, 28);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t1 = ($l1 === $l2);
if ($t1) { break 3; }
C569::f569($l0, ($l0 + $l2) & 0xFFFFFFFF, $l2);
$l2 = ($l2 + 28) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
