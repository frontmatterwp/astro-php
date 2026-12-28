<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11417 {
public static function f11417($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
do {
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t0 = ($l1 === 0);
if ($t0) { break 1; }
$s0 = 2147483648 >> ((__clz32((__divu((($l0 - $l3) & 0xFFFFFFFF), $l1)))) & 31);
return $s0;
} while (false);
C11819::f11819(1222724);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
