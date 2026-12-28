<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11107 {
public static function f11107($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
C10308::f10308(($l3 + 8) & 0xFFFFFFFF, $l0);
do {
$t0 = $l3 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l0 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l1 < $l0);
if ($t1) { break 1; }
C11779::f11779($l1, $l0, $l2);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t2 = $l3 + 8; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l0 = unpack('V', $__astroCompiler_M, $t2)[1];
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
return ($l0 + (($l1 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
