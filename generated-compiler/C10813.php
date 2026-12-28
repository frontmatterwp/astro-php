<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10813 {
public static function f10813($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
return (((unpack('V', $__astroCompiler_M, $t1)[1]) > 1)) ? (unpack('V', $__astroCompiler_M, $t0)[1]) : (($l0 + 4) & 0xFFFFFFFF);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
