<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4661 {
public static function f4661($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = ($l3 === $l2);
if ($t0) { break 1; }
$l3 = ($l3 - $l2) & 0xFFFFFFFF;
$l2 = ($l0 + (__mul32($l2, 24))) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t1 = ($l3 === 0);
if ($t1) { break 2; }
do {
$t2 = $l2; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = ((unpack('V', $__astroCompiler_M, $t2)[1]) === 4294967295);
if ($t3) { break 1; }
C20::f20($l2);
} while (false);
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l2 = ($l2 + 24) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
