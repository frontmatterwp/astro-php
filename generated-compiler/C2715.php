<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2715 {
public static function f2715($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
do {
$t0 = ($l1 >= $l2);
if ($t0) { break 1; }
C11753::f11753(1097068, 33, 1097104);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = ($l1 - $l2) & 0xFFFFFFFF;
C1537::f1537($l1, ($l0 + (__mul32($l1, 24))) & 0xFFFFFFFF, $l2);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
