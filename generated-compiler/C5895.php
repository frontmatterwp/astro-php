<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5895 {
public static function f5895($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = C5651::f5651(unpack('V', $__astroCompiler_M, $t0)[1], unpack('V', $__astroCompiler_M, $t1)[1], unpack('V', $__astroCompiler_M, $t2)[1]);
$t4 = $t3 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
return (int)(((unpack('V', $__astroCompiler_M, $t4)[1]) === 0));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
