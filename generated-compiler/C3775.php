<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3775 {
public static function f3775($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = C3776::f3776($l1);
$t1 = $l1 + 64; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l1 + 56; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l1 + 48; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = C3777::f3777(unpack('V', $__astroCompiler_M, $t1)[1], ((unpack('V', $__astroCompiler_M, $t2)[1]) - (unpack('V', $__astroCompiler_M, $t3)[1])) & 0xFFFFFFFF);
C3573::f3573(($l1 + 152) & 0xFFFFFFFF, $t4);
return 1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
