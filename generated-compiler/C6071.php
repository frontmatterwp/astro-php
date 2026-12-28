<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6071 {
public static function f6071($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l1 + 12; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = $l2 + 12; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = C6082::f6082(ord($__astroCompiler_M[$t0]), ord($__astroCompiler_M[$t1]));
$l4 = $t2;
C6009::f6009(($l3 + 4) & 0xFFFFFFFF, $l1, $l2);
C6059::f6059($l0, $l4 & 255, ($l3 + 4) & 0xFFFFFFFF);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
