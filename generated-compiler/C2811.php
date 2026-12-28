<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2811 {
public static function f2811($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l5 = 0;
$l6 = 0;
$l5 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
$t0 = $l4 + 352; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l6 = unpack('V', $__astroCompiler_M, $t0)[1];
C2653::f2653(($l5 + 8) & 0xFFFFFFFF, $l4);
C2472::f2472($l5, $l6, $l2, $l3, $l0, $l1, ($l5 + 8) & 0xFFFFFFFF, 0);
$t1 = $l5 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
$__astroCompiler_G0 = ($l5 + 32) & 0xFFFFFFFF;
return $l4;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
