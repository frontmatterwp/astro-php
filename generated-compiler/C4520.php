<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4520 {
public static function f4520($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = C3776::f3776($l0);
$t1 = (($l0 + 73) & 0xFFFFFFFF); $t2 = 1; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255);
$t3 = $l0 + 64; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = $l0 + 56; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l0 + 48; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
C3825::f3825(($l0 + 176) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t3)[1], ((unpack('V', $__astroCompiler_M, $t4)[1]) - (unpack('V', $__astroCompiler_M, $t5)[1])) & 0xFFFFFFFF);
return 2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
