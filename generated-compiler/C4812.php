<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4812 {
public static function f4812($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = (unpack('V', $__astroCompiler_M, $t1)[1]); if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
C4759::f4759(((unpack('V', $__astroCompiler_M, $t0)[1]) + 8) & 0xFFFFFFFF, $l1, 19, (ord($__astroCompiler_M[$t2])) & 2);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
