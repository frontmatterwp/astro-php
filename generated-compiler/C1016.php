<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1016 {
public static function f1016($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l5 = 0;
$l5 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
C1017::f1017(($l5 + 4) & 0xFFFFFFFF, $l2);
$t0 = $l5 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l5 + 12; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
C1018::f1018($l0, $l1, unpack('V', $__astroCompiler_M, $t0)[1], unpack('V', $__astroCompiler_M, $t1)[1], $l3, $l4);
C20::f20(($l5 + 4) & 0xFFFFFFFF);
$__astroCompiler_G0 = ($l5 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
