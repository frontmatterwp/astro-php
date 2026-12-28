<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4944 {
public static function f4944($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
C4949::f4949(($l0 + 8) & 0xFFFFFFFF, $l1, $l4);
C5931::f5931(($l3 + 8) & 0xFFFFFFFF, ($l0 + 20) & 0xFFFFFFFF);
$t0 = $l3 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = ((unpack('V', $__astroCompiler_M, $t0)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t1 = $l3 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l5 = unpack('V', $__astroCompiler_M, $t1)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t2 = ($l4 === 0);
if ($t2) { break 2; }
C4948::f4948($l5, $l1, $l2);
$l4 = ($l4 + 4294967288) & 0xFFFFFFFF;
$l5 = ($l5 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C4950::f4950(($l0 + 36) & 0xFFFFFFFF, $l1, $l4);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
