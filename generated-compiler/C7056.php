<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7056 {
public static function f7056($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l2 = 0;
C73::f73();
do {
$t0 = C69::f69($l1, $l0);
$l2 = $t0;
$t1 = $l2;
if ($t1) { break 1; }
C11732::f11732($l0, $l1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
