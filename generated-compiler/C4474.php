<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4474 {
public static function f4474($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = ((($l0 > 261631)) ? 1078976 : ((($l0 >> (9 & 31)) + 1183912) & 0xFFFFFFFF)); if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = (((((ord($__astroCompiler_M[$t0])) << (5 & 31)) & 0xFFFFFFFF) + (($l0 >> (3 & 31)) & 63)) & 0xFFFFFFFF) + 1186560; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
return ((ord($__astroCompiler_M[$t1])) >> (($l0 & 7) & 31)) & 1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
