<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5997 {
public static function f5997($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
do {
$t0 = ($l1 === 0);
if ($t0) { break 1; }
$s0 = __remu($l0, $l1);
return $s0;
} while (false);
C11820::f11820($l2);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
