<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3787 {
public static function f3787($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l1 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
$t0 = $l0 + 216; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
C3793::f3793(($l1 + 16) & 0xFFFFFFFF, 16, unpack('V', $__astroCompiler_M, $t0)[1]);
C4470::f4470(($l1 + 8) & 0xFFFFFFFF, $l0, ($l1 + 16) & 0xFFFFFFFF, 1);
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l1 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = C4301::f4301(unpack('V', $__astroCompiler_M, $t1)[1], unpack('V', $__astroCompiler_M, $t2)[1]);
$l0 = $t3;
$__astroCompiler_G0 = ($l1 + 32) & 0xFFFFFFFF;
return $l0 & 255;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
