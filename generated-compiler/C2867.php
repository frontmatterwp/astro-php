<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2867 {
public static function f2867($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 352; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
C1413::f1413(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t0)[1], $l0);
$t1 = $l2 + 12; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l1 = unpack('V', $__astroCompiler_M, $t1)[1];
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
