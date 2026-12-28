<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10282 {
public static function f10282($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l1 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
$t0 = $l1 + 8; $t1 = 0; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
__st64($__astroCompiler_M, $t0, $t1);
$t2 = $l1; $t3 = 0; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
__st64($__astroCompiler_M, $t2, $t3);
C10494::f10494($l0, $l1);
C10494::f10494(($l0 + 16) & 0xFFFFFFFF, $l1);
C10494::f10494(($l0 + 32) & 0xFFFFFFFF, $l1);
$t4 = $l0 + 56; $t5 = 0; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
__st64($__astroCompiler_M, $t4, $t5);
$t6 = $l0 + 48; $t7 = 0; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
__st64($__astroCompiler_M, $t6, $t7);
$__astroCompiler_G0 = ($l1 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
