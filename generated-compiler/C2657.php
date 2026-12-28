<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2657 {
public static function f2657($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l4 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$t0 = $l3 + 352; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l5 = unpack('V', $__astroCompiler_M, $t0)[1];
C1067::f1067(($l4 + 8) & 0xFFFFFFFF, $l0, 2, $l3);
$t1 = $l4 + 12; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
C1394::f1394($l4, $l5, 0, 0, 0, unpack('V', $__astroCompiler_M, $t1)[1], $l1, $l2);
$t2 = $l4 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l3 = unpack('V', $__astroCompiler_M, $t2)[1];
$__astroCompiler_G0 = ($l4 + 16) & 0xFFFFFFFF;
return $l3;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
