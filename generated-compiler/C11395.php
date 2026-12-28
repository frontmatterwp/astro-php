<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11395 {
public static function f11395($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l2 > 513);
if ($t1) { break 1; }
C11779::f11779(513, $l2, $l1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
return ((unpack('V', $__astroCompiler_M, $t2)[1]) + 513) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
