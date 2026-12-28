<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5744 {
public static function f5744($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C3367::f3367(($l2 + 8) & 0xFFFFFFFF, $l0);
$t0 = $l2 + 8; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$t1 = $l2 + 16; $t2 = unpack('P', $__astroCompiler_M, $t0)[1]; if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
__st64($__astroCompiler_M, $t1, $t2);
$t3 = $l1; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$t4 = $l2 + 24; $t5 = unpack('P', $__astroCompiler_M, $t3)[1]; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
__st64($__astroCompiler_M, $t4, $t5);
$t6 = C5684::f5684(($l2 + 16) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF);
$l0 = $t6;
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
