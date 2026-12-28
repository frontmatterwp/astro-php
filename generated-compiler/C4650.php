<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4650 {
public static function f4650($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0.0;
$l3 = 0;
$l4 = 0;
$l2 = 0.0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t0 = ($l1 === 0);
if ($t0) { break 2; }
$t1 = $l0; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l3 = ord($__astroCompiler_M[$t1]);
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l4 = $l3 & 15;
$t2 = C11683::f11683($l2, 16.0, (float)((($l3 < 65)) ? $l4 : (($l4 + 9) & 0xFFFFFFFF)));
$l2 = $t2;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
