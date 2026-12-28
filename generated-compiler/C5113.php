<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5113 {
public static function f5113($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l1 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l2 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = ((unpack('V', $__astroCompiler_M, $t0)[1]) <= $l2);
if ($t2) { break 1; }
C5114::f5114(($l1 + 8) & 0xFFFFFFFF, $l0, $l2, 8);
$t3 = $l1 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l0 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = ($l0 !== 4294967295);
if ($t4) { break 2; }
} while (false);
$__astroCompiler_G0 = ($l1 + 16) & 0xFFFFFFFF;
return;
} while (false);
$t5 = $l1 + 12; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
C11727::f11727($l0, unpack('V', $__astroCompiler_M, $t5)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
