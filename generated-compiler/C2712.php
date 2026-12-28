<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2712 {
public static function f2712($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$t0 = $l1 + 64; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('P', $__astroCompiler_M, $t0)[1];
C830::f830($l0, $l1);
C830::f830(($l0 + 12) & 0xFFFFFFFF, ($l1 + 12) & 0xFFFFFFFF);
C830::f830(($l0 + 24) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF);
$t1 = $l1 + 72; if ($t1 < 0 || $t1 + 2 > $__astroCompiler_N) __oob($t1);
$l3 = (ord($__astroCompiler_M[$t1]) | (ord($__astroCompiler_M[$t1 + 1]) << 8));
C2687::f2687(($l0 + 36) & 0xFFFFFFFF, ($l1 + 36) & 0xFFFFFFFF);
$t2 = $l0 + 72; $t3 = $l3; if ($t2 < 0 || $t2 + 2 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255);
$t4 = $l0 + 64; $t5 = $l2; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
__st64($__astroCompiler_M, $t4, $t5);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
