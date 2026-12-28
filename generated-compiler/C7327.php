<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7327 {
public static function f7327($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0 + 12; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = (((ord($__astroCompiler_M[$t0])) & 1) === 0);
if ($t1) { break 1; }
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$s0 = unpack('V', $__astroCompiler_M, $t2)[1];
return $s0;
} while (false);
C11809::f11809(1197796);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
