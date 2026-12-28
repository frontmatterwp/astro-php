<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11380 {
public static function f11380($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
do {
$t0 = ($l1 === 0);
if ($t0) { break 1; }
$s0 = __divu((((($l0 + $l1) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF), $l1);
return $s0;
} while (false);
C11819::f11819(1221304);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
