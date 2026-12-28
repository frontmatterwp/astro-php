<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5160 {
public static function f5160() {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l0 = 0;
do {
$t0 = C5211::f5211();
$l0 = $t0;
$t1 = $l0;
if ($t1) { break 1; }
C11732::f11732(8, 408);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
