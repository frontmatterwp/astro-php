<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11351 {
public static function f11351($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l1 = 0;
$t0 = C11379::f11379($l0);
$l1 = $t0;
do {
$t1 = ($l0 === 0);
if ($t1) { break 1; }
$s0 = __divu((($l1 << (3 & 31)) & 0xFFFFFFFF), ($l0 & 255));
return $s0;
} while (false);
C11819::f11819(1221232);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
