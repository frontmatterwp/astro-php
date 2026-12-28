<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9754 {
public static function f9754($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
do {
$t0 = (($l0 & 255) === 255);
if ($t0) { break 1; }
$s0 = $l0;
return $s0;
} while (false);
C11812::f11812(1205104, 136, 1205240);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
