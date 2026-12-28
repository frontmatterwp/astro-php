<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1208 {
public static function f1208($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C1204::f1204(($l2 + 8) & 0xFFFFFFFF, $l0, $l1);
$l1 = 0;
do {
do {
$t0 = $l2 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) !== 1);
if ($t1) { break 1; }
$t2 = $l2 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l1 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l0 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l3 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = ($l1 >= $l3);
if ($t4) { break 2; }
$t5 = $l0 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l1 = ((((unpack('V', $__astroCompiler_M, $t5)[1]) + (__mul32($l1, 52))) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
$s0 = $l1;
return $s0;
} while (false);
C11779::f11779($l1, $l3, 1094696);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
