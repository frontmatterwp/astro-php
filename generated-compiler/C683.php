<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C683 {
public static function f683($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l1 = 0;
C73::f73();
do {
$t0 = C69::f69($l0, 4);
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
