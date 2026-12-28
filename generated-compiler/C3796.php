<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3796 {
public static function f3796($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l0 + 64; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
C4494::f4494(($l3 + 8) & 0xFFFFFFFF, $l0, unpack('V', $__astroCompiler_M, $t0)[1], $l1, $l2);
$t1 = (($l0 + 74) & 0xFFFFFFFF); $t2 = 1; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
