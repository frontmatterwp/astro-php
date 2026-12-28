<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C771 {
public static function f771($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l3 = 0;
$l2 = __mul32($l2, 20);
$l3 = ($l0 + 144) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t0 = ($l2 === 0);
if ($t0) { break 2; }
C11382::f11382($l3, 1083708, 1);
C772::f772($l0, ($l1 + 8) & 0xFFFFFFFF);
C11382::f11382($l3, 1082335, 1);
$l2 = ($l2 + 4294967276) & 0xFFFFFFFF;
$l1 = ($l1 + 20) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
