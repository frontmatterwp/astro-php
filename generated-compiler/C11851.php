<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11851 {
public static function f11851($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = (unpack('V', $__astroCompiler_M, $t0)[1]); if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = 0 + 1280488; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = (unpack('V', $__astroCompiler_M, $t2)[1]); if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = (__indirect(unpack('V', $__astroCompiler_M, $t3)[1], 'I32,I32->I32'))(unpack('V', $__astroCompiler_M, $t1)[1], $l1);
return $t4;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
