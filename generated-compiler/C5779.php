<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5779 {
public static function f5779($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0 + 72; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = $l1 ^ 4294967295;
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) > $l1);
if ($t1) { break 1; }
C11769::f11769(1149368, 39, 1149352);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t2 = $l0 + 68; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
return ((unpack('V', $__astroCompiler_M, $t2)[1]) + (($l1 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
