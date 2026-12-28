<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2721 {
public static function f2721($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0 + 72; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = $l1 ^ 4294967295;
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) > $l1);
if ($t1) { break 1; }
C11769::f11769(1106648, 39, 1106632);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t2 = $l0 + 68; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = (((unpack('V', $__astroCompiler_M, $t2)[1]) + (($l1 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t3 < 0 || $t3 + 2 > $__astroCompiler_N) __oob($t3);
return (ord($__astroCompiler_M[$t3]) | (ord($__astroCompiler_M[$t3 + 1]) << 8));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
