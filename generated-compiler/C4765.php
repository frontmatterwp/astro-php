<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4765 {
public static function f4765($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = (unpack('V', $__astroCompiler_M, $t1)[1]); if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = $l0 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = (unpack('V', $__astroCompiler_M, $t3)[1]); if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
C4759::f4759(((unpack('V', $__astroCompiler_M, $t0)[1]) + 8) & 0xFFFFFFFF, $l1, ord($__astroCompiler_M[$t2]), ord($__astroCompiler_M[$t4]));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
