<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4649 {
public static function f4649($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l7 = 0;
$l8 = 0;
$l7 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l7;
C5931::f5931(($l7 + 8) & 0xFFFFFFFF, $l5);
$t0 = $l7 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l5 = ((unpack('V', $__astroCompiler_M, $t0)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t1 = $l7 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l8 = unpack('V', $__astroCompiler_M, $t1)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t2 = ($l5 === 0);
if ($t2) { break 2; }
C4648::f4648($l0, $l1, $l2, $l3, $l4, $l8, $l6);
$l5 = ($l5 + 4294967288) & 0xFFFFFFFF;
$l8 = ($l8 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l7 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
