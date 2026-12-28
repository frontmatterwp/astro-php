<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7552 {
public static function f7552($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = ((($l0 & 255) << (2 & 31)) & 0xFFFFFFFF) + 1220960; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
return unpack('g', $__astroCompiler_M, $t0)[1];
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
