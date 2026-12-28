<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6190 {
public static function f6190($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 24; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
return ((unpack('V', $__astroCompiler_M, $t0)[1]) + ((int)(((unpack('V', $__astroCompiler_M, $t1)[1]) !== 0)))) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
