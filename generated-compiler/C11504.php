<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11504 {
public static function f11504($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = (unpack('V', $__astroCompiler_M, $t0)[1]); if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l0 = ord($__astroCompiler_M[$t1]);
$t2 = (($l0 << (2 & 31)) & 0xFFFFFFFF) + 1233508; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l0 + 1233500; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = C11800::f11800($l1, unpack('V', $__astroCompiler_M, $t2)[1], ord($__astroCompiler_M[$t3]));
return $t4;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
