<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11386 {
public static function f11386($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l1 < 514);
if ($t1) { break 1; }
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = (unpack('V', $__astroCompiler_M, $t2)[1]) + 513; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$s0 = ((ord($__astroCompiler_M[$t3])) & 8) >> (3 & 31);
return $s0;
} while (false);
C11779::f11779(513, $l1, 1221456);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
