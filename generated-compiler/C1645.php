<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1645 {
public static function f1645($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
C1734::f1734(($l0 + 644) & 0xFFFFFFFF, $l1, $l2);
C1554::f1554($l2, 53, $l1);
C1558::f1558($l0, ($l1 + 8) & 0xFFFFFFFF, $l2);
$t0 = $l2 + 340; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l2 + 340; $t2 = ((unpack('V', $__astroCompiler_M, $t0)[1]) + 4294967288) & 0xFFFFFFFF; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255); $__astroCompiler_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroCompiler_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroCompiler_M[$t1 + 3] = chr(($t2 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
