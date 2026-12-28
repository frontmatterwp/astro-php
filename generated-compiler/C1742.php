<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1742 {
public static function f1742($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
C1743::f1743(($l0 + 408) & 0xFFFFFFFF, $l1, $l2);
C1554::f1554($l2, 155, $l1);
C1737::f1737($l0, ($l1 + 8) & 0xFFFFFFFF, $l2);
$t0 = $l2 + 340; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = (unpack('V', $__astroCompiler_M, $t0)[1]); $t2 = 156; if ($t1 < 0 || $t1 + 2 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255); $__astroCompiler_M[$t1 + 1] = chr(($t2 >> 8) & 255);
C1556::f1556(($l0 + 852) & 0xFFFFFFFF, ($l1 + 44) & 0xFFFFFFFF, $l2);
$t3 = $l2 + 340; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = $l2 + 340; $t5 = ((unpack('V', $__astroCompiler_M, $t3)[1]) + 4294967288) & 0xFFFFFFFF; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
