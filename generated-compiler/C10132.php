<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10132 {
public static function f10132($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l5 = 0;
$l5 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
C10492::f10492(($l5 + 12) & 0xFFFFFFFF, $l1, $l2, $l3, $l4);
$t0 = $l5 + 24; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 8; $t2 = unpack('P', $__astroCompiler_M, $t0)[1]; if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
__st64($__astroCompiler_M, $t1, $t2);
$t3 = $l5 + 16; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$t4 = $l0; $t5 = unpack('P', $__astroCompiler_M, $t3)[1]; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
__st64($__astroCompiler_M, $t4, $t5);
$__astroCompiler_G0 = ($l5 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
