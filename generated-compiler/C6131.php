<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6131 {
public static function f6131($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
return (int)((((((ord($__astroCompiler_M[$t0])) + 4294967283) & 0xFFFFFFFF) & 255) < 3));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
