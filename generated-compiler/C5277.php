<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5277 {
public static function f5277($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
do {
$t0 = $l0 + 24; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) === 0);
if ($t1) { break 1; }
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t2 = C5272::f5272($l0);
$l1 = $t2;
$t3 = ($l1 === 0);
if ($t3) { break 2; }
C5359::f5359(($l1 + 4294967260) & 0xFFFFFFFF);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
