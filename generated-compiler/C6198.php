<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6198 {
public static function f6198($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0 + 64; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
return (ord($__astroCompiler_M[$t0])) & 1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
