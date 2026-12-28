<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1796 {
public static function f1796($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
C1554::f1554($l2, 270, $l1);
C1727::f1727($l0, ($l1 + 8) & 0xFFFFFFFF, $l2);
$t0 = $l2 + 340; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1; $t2 = 271; if ($t1 < 0 || $t1 + 2 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255); $__astroCompiler_M[$t1 + 1] = chr(($t2 >> 8) & 255);
$t3 = $l2 + 340; $t4 = ($l1 + 4294967288) & 0xFFFFFFFF; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
