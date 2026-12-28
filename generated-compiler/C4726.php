<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4726 {
public static function f4726($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$t0 = $l0 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = (unpack('V', $__astroCompiler_M, $t2)[1]); if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l1 = ((unpack('V', $__astroCompiler_M, $t3)[1]) << (4 & 31)) & 0xFFFFFFFF;
$l2 = ((unpack('V', $__astroCompiler_M, $t1)[1]) + $l1) & 0xFFFFFFFF;
$t4 = $l0 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l0 = ((((unpack('V', $__astroCompiler_M, $t4)[1]) - $l1) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
C4727::f4727(unpack('V', $__astroCompiler_M, $t0)[1], $l2, ($l2 + ((($l0 < 15)) ? $l0 : 15)) & 0xFFFFFFFF);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
