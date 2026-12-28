<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6157 {
public static function f6157($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
return ((unpack('V', $__astroCompiler_M, $t0)[1]) + 8) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
