<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3800 {
public static function f3800($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$t0 = $l0 + 52; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0 + 56; $t2 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255); $__astroCompiler_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroCompiler_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroCompiler_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0 + 64; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = $l0 + 48; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = C3777::f3777(unpack('V', $__astroCompiler_M, $t3)[1], ($l1 - (unpack('V', $__astroCompiler_M, $t4)[1])) & 0xFFFFFFFF);
C3573::f3573(($l0 + 152) & 0xFFFFFFFF, $t5);
return 1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
