<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7378 {
public static function f7378($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0 + 220; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 220; $t2 = ((unpack('V', $__astroCompiler_M, $t0)[1]) + $l2) & 0xFFFFFFFF; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255); $__astroCompiler_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroCompiler_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroCompiler_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0 + 196; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C7380::f7380(unpack('V', $__astroCompiler_M, $t3)[1], $l1, $l2);
return 0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
