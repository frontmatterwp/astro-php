<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10401 {
public static function f10401($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = (unpack('V', $__astroCompiler_M, $t1)[1]); if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = C10402::f10402(unpack('V', $__astroCompiler_M, $t0)[1], ((((unpack('V', $__astroCompiler_M, $t2)[1]) + (__mul32(((0 - $l1) & 0xFFFFFFFF), 24))) & 0xFFFFFFFF) + 4294967272) & 0xFFFFFFFF);
return $t3;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
