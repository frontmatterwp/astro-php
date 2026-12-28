<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3435 {
public static function f3435($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = ($l3 << (2 & 31)) & 0xFFFFFFFF;
$t0 = C3434::f3434($l0, $l1, $l4);
$l4 = $t0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t1 = ($l3 === 0);
if ($t1) { break 2; }
$t2 = $l2; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C5782::f5782($l0, unpack('V', $__astroCompiler_M, $t2)[1], $l4);
$l3 = ($l3 + 4294967292) & 0xFFFFFFFF;
$l2 = ($l2 + 4) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l4;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
