<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6790 {
public static function f6790($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
C6156::f6156(($l2 + 4) & 0xFFFFFFFF, ord($__astroCompiler_M[$t0]));
$t1 = $l2 + 12; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = C11863::f11863(($l2 + 4) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t1)[1], $l1);
$l0 = $t2;
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
