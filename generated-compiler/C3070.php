<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3070 {
public static function f3070($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l4 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$t0 = $l3 + 352; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = C1112::f1112($l3, $l0, 11);
$l0 = $t1;
C1105::f1105(($l4 + 8) & 0xFFFFFFFF, $l3, 0, 0, $l1, $l2);
$t2 = $l4 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C2654::f2654($l4, $l3, 0, 0, 64, $l0, 5, unpack('V', $__astroCompiler_M, $t2)[1]);
$t3 = $l4 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l3 = unpack('V', $__astroCompiler_M, $t3)[1];
$__astroCompiler_G0 = ($l4 + 16) & 0xFFFFFFFF;
return $l3;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
