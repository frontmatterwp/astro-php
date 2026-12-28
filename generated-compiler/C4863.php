<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4863 {
public static function f4863($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = C5768::f5768(($l1 + 80) & 0xFFFFFFFF);
C5931::f5931(($l3 + 8) & 0xFFFFFFFF, ($t0 + 12) & 0xFFFFFFFF);
do {
$t1 = $l3 + 12; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
$l1 = $l2 ^ 4294967295;
$t2 = ($l4 > $l1);
if ($t2) { break 1; }
C11779::f11779($l1, $l4, 1140564);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t3 = $l3 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = (((unpack('V', $__astroCompiler_M, $t3)[1]) + (__mul32($l1, 12))) & 0xFFFFFFFF); if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
$t5 = $l0; $t6 = unpack('P', $__astroCompiler_M, $t4)[1]; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
__st64($__astroCompiler_M, $t5, $t6);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
