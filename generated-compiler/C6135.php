<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6135 {
public static function f6135($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = unpack('V', $__astroCompiler_M, $t0)[1];
if ($t1) { break 1; }
C11779::f11779(0, 0, $l1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t2 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
return unpack('V', $__astroCompiler_M, $t2)[1];
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
