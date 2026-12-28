<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4515 {
public static function f4515($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = C4516::f4516();
C3573::f3573(($l0 + 152) & 0xFFFFFFFF, $t0);
$t1 = $l0 + 52; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l0 + 56; $t3 = unpack('V', $__astroCompiler_M, $t1)[1]; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
return 0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
