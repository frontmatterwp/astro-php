<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4654 {
public static function f4654($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0.0;
$l2 = ($l0 + $l1) & 0xFFFFFFFF;
$l4 = 0.0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t0 = ($l0 === $l2);
if ($t0) { break 2; }
$t1 = $l0; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l1 = ord($__astroCompiler_M[$t1]);
$l3 = ($l0 + 1) & 0xFFFFFFFF;
$l0 = $l3;
$t2 = ($l1 === 95);
if ($t2) { continue 1; }
$l0 = $l1 & 15;
$t3 = C11683::f11683($l4, 16.0, (float)((($l1 < 65)) ? $l0 : (($l0 + 9) & 0xFFFFFFFF)));
$l4 = $t3;
$l0 = $l3;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l4;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
