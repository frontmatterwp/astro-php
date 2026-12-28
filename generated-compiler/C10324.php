<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10324 {
public static function f10324($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
C9682::f9682(($l2 + 8) & 0xFFFFFFFF, unpack('g', $__astroCompiler_M, $t0)[1], $l1);
$t1 = $l2 + 8; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l0 = ord($__astroCompiler_M[$t1]);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return (int)(($l0 === 2));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
