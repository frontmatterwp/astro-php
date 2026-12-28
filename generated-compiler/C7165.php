<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7165 {
public static function f7165($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0 + 16; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
return unpack('V', $__astroCompiler_M, $t0)[1];
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
