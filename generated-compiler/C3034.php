<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3034 {
public static function f3034($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
do {
$t0 = C5768::f5768(($l0 + 80) & 0xFFFFFFFF);
$l0 = $t0;
$t1 = $l0 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l2 = unpack('V', $__astroCompiler_M, $t1)[1];
$l1 = $l1 ^ 4294967295;
$t2 = ($l2 > $l1);
if ($t2) { break 1; }
C11779::f11779($l1, $l2, 1111280);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
return ((unpack('V', $__astroCompiler_M, $t3)[1]) + (__mul32($l1, 20))) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
