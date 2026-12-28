<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3887 {
public static function f3887($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = ((($l0 & 255) << (1 & 31)) & 0xFFFFFFFF) + 1139644; if ($t0 < 0 || $t0 + 2 > $__astroCompiler_N) __oob($t0);
return (ord($__astroCompiler_M[$t0]) | (ord($__astroCompiler_M[$t0 + 1]) << 8));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
