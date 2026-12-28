<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4008 {
public static function f4008($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l1 + 56; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l1 + 48; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l1 + 64; $t3 = ((unpack('V', $__astroCompiler_M, $t0)[1]) - (($l2 + (unpack('V', $__astroCompiler_M, $t1)[1])) & 0xFFFFFFFF)) & 0xFFFFFFFF; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
C4475::f4475(($l1 + 48) & 0xFFFFFFFF, ($l2 + 4294967295) & 0xFFFFFFFF);
C3990::f3990($l0, $l1, 107);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
