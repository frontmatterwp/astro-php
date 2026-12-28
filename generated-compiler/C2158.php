<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2158 {
public static function f2158($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
do {
$t0 = $l0 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = unpack('V', $__astroCompiler_M, $t0)[1];
if ($t1) { break 1; }
$t2 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l1 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = ($l1 === 0);
if ($t3) { break 2; }
$t4 = $l0 + 16; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l0 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l0 + 308; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
C5782::f5782(($l0 + 224) & 0xFFFFFFFF, $l1, unpack('V', $__astroCompiler_M, $t5)[1]);
} while (false);
return;
} while (false);
C11809::f11809(1101268);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
