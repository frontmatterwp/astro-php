<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7522 {
public static function f7522($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l1 = 0;
do {
$t0 = C1534::f1534(4, $l0);
$l1 = $t0;
$t1 = $l1;
if ($t1) { break 1; }
C11732::f11732(4, $l0);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
