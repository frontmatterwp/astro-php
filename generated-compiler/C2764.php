<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2764 {
public static function f2764($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$t0 = C2725::f2725($l0);
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l1 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C70::f70($l1, ((unpack('V', $__astroCompiler_M, $t2)[1]) - $l1) & 0xFFFFFFFF, 4);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
