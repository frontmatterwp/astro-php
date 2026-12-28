<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2714 {
public static function f2714($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
do {
$t0 = ($l1 >= $l2);
if ($t0) { break 1; }
C11753::f11753(1097016, 35, 1097052);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1537::f1537($l2, ($l0 + (__mul32($l2, 24))) & 0xFFFFFFFF, ($l1 - $l2) & 0xFFFFFFFF);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
