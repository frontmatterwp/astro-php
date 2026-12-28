<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5042 {
public static function f5042($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$t0 = $l0 + 20; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l3 = ord($__astroCompiler_M[$t0]);
$t1 = (($l3 << (2 & 31)) & 0xFFFFFFFF) + 1142436; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l3 + 1142432; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
C5201::f5201(($l1 + 160) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t1)[1], ord($__astroCompiler_M[$t2]));
C4769::f4769($l1);
C4757::f4757(($l0 + 8) & 0xFFFFFFFF, $l1, $l2);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
