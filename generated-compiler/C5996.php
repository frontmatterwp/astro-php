<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5996 {
public static function f5996($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
do {
$t0 = ($l1 === 0);
if ($t0) { break 1; }
$s0 = __divu($l0, $l1);
return $s0;
} while (false);
C11819::f11819($l2);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
