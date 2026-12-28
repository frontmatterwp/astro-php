<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4599 {
public static function f4599() {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l0 = 0;
do {
$t0 = C4600::f4600();
$l0 = $t0;
$t1 = $l0;
if ($t1) { break 1; }
C11732::f11732(4, 88);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
