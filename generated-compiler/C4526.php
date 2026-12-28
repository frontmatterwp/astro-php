<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4526 {
public static function f4526($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l4 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$t0 = $l0 + 64; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
C4527::f4527(($l4 + 4) & 0xFFFFFFFF, ($l0 + 16) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t0)[1], ($l1) ? $l2 : 0, $l3);
$t1 = (($l0 + 74) & 0xFFFFFFFF); $t2 = 1; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255);
$__astroCompiler_G0 = ($l4 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
