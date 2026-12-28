<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10785 {
public static function f10785() {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l0 = 0;
do {
$t0 = C10786::f10786();
$l0 = $t0;
$t1 = $l0;
if ($t1) { break 1; }
C11732::f11732(4, 8);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
