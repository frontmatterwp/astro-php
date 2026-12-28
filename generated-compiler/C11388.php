<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11388 {
public static function f11388($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l1 > 255);
if ($t1) { break 1; }
C11770::f11770(0, 256, $l1, 1221488);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
return unpack('V', $__astroCompiler_M, $t2)[1];
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
