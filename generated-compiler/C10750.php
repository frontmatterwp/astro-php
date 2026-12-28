<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10750 {
public static function f10750($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l4 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
C10779::f10779(($l4 + 12) & 0xFFFFFFFF, $l1, $l2);
do {
$t0 = $l4 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) === 4294967294);
if ($t1) { break 1; }
__copy($__astroCompiler_M, $l0, ($l4 + 12) & 0xFFFFFFFF, 36);
$__astroCompiler_G0 = ($l4 + 48) & 0xFFFFFFFF;
return;
} while (false);
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C11739::f11739($l2, unpack('V', $__astroCompiler_M, $t2)[1], $l3);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
