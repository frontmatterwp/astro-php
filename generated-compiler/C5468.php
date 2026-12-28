<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5468 {
public static function f5468($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = (((((ord($__astroCompiler_M[$t0])) + 4294967255) & 0xFFFFFFFF) & 255) > 246);
if ($t1) { break 1; }
C11809::f11809(1149176);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
