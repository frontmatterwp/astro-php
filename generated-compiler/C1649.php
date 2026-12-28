<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1649 {
public static function f1649($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
C1554::f1554($l2, 36, $l1);
C1558::f1558($l0, ($l1 + 8) & 0xFFFFFFFF, $l2);
$t0 = $l2 + 340; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = (unpack('V', $__astroCompiler_M, $t0)[1]); $t2 = 37; if ($t1 < 0 || $t1 + 2 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255); $__astroCompiler_M[$t1 + 1] = chr(($t2 >> 8) & 255);
C1558::f1558($l0, ($l1 + 16) & 0xFFFFFFFF, $l2);
$t3 = $l2 + 340; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = (unpack('V', $__astroCompiler_M, $t3)[1]); $t5 = 38; if ($t4 < 0 || $t4 + 2 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255);
C1558::f1558($l0, ($l1 + 24) & 0xFFFFFFFF, $l2);
$t6 = $l2 + 340; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l2 + 340; $t8 = ((unpack('V', $__astroCompiler_M, $t6)[1]) + 4294967288) & 0xFFFFFFFF; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
