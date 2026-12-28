<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4768 {
public static function f4768($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l2 = __mul32($l2, 20);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t0 = ($l2 === 0);
if ($t0) { break 2; }
C4871::f4871($l1, $l0, $l2);
C4769::f4769($l0);
$l2 = ($l2 + 4294967276) & 0xFFFFFFFF;
$l1 = ($l1 + 20) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
