<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2966 {
public static function f2966($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l4 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$t0 = $l3 + 352; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = C1107::f1107($l3, 1095967, 9);
$l5 = $t1;
$t2 = C2771::f2771($l3, 4, 7, $l0);
C2774::f2774(($l4 + 8) & 0xFFFFFFFF, $l3, 0, 0, 28, $t2, 3, 5, $l5);
$t3 = $l4 + 12; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C2777::f2777($l4, $l3, 0, 0, 14, unpack('V', $__astroCompiler_M, $t3)[1], 1, $l1, $l2);
$t4 = $l4 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l3 = unpack('V', $__astroCompiler_M, $t4)[1];
$__astroCompiler_G0 = ($l4 + 16) & 0xFFFFFFFF;
return $l3;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
