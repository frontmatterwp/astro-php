<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5739 {
public static function f5739($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = C5740::f5740(unpack('V', $__astroCompiler_M, $t0)[1], unpack('V', $__astroCompiler_M, $t1)[1], $l1);
$t3 = $t2; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
return unpack('V', $__astroCompiler_M, $t3)[1];
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
