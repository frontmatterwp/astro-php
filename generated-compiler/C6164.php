<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6164 {
public static function f6164($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
return (int)(((unpack('V', $__astroCompiler_M, $t0)[1]) === 0));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
