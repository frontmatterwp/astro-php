<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10797 {
public static function f10797($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 8; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = C3103::f3103(unpack('V', $__astroCompiler_M, $t0)[1], ord($__astroCompiler_M[$t1]), unpack('V', $__astroCompiler_M, $t2)[1], $l1);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
