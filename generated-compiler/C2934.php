<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2934 {
public static function f2934($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l7 = 0;
$l8 = 0;
$l7 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l7;
$t0 = C2935::f2935($l1, $l2, $l6);
$l8 = $t0;
$t1 = C2936::f2936($l1, $l2, $l3, $l6);
$l2 = $t1;
$t2 = $l6 + 352; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C1093::f1093(($l7 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t2)[1], $l4, $l5, $l0, $l8, $l2);
$t3 = $l7 + 12; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l6 = unpack('V', $__astroCompiler_M, $t3)[1];
$__astroCompiler_G0 = ($l7 + 16) & 0xFFFFFFFF;
return $l6;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
