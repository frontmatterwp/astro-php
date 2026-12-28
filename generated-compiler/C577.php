<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C577 {
public static function f577($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
do {
do {
$t0 = ((($l2 + 4294967295) & 0xFFFFFFFF) >= $l1);
if ($t0) { break 1; }
$l1 = __mul32($l1, 12);
$l2 = __mul32($l2, 12);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t1 = ($l1 === $l2);
if ($t1) { break 3; }
C570::f570($l0, ($l0 + $l2) & 0xFFFFFFFF, $l2);
$l2 = ($l2 + 12) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
