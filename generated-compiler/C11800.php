<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11800 {
public static function f11800($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = (unpack('V', $__astroCompiler_M, $t1)[1]) + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = (__indirect(unpack('V', $__astroCompiler_M, $t2)[1], 'I32,I32,I32->I32'))(unpack('V', $__astroCompiler_M, $t0)[1], $l1, $l2);
return $t3;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
