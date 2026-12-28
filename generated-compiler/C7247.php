<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7247 {
public static function f7247($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l5 = 0;
$l5 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
C7248::f7248(($l5 + 8) & 0xFFFFFFFF, $l1, $l2, 27, $l4);
do {
$t0 = $l5 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l5 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l1 = unpack('V', $__astroCompiler_M, $t1)[1];
$l2 = ((unpack('V', $__astroCompiler_M, $t0)[1]) - $l1) & 0xFFFFFFFF;
$t2 = ($l3 > ((27 - $l2) & 0xFFFFFFFF));
if ($t2) { break 1; }
do {
$l4 = ($l2 << (5 & 31)) & 0xFFFFFFFF;
$t3 = ($l4 === 0);
if ($t3) { break 1; }
__copy($__astroCompiler_M, ($l0 + (($l3 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, ($l0 + (($l1 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l4);
} while (false);
$__astroCompiler_G0 = ($l5 + 16) & 0xFFFFFFFF;
return;
} while (false);
C11769::f11769(1196088, 43, $l4);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
