<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7309 {
public static function f7309($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 976; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
C7317::f7317(($l2 + 8) & 0xFFFFFFFF, ($l1 + 112) & 0xFFFFFFFF, ord($__astroCompiler_M[$t0]), 1197748);
$t1 = $l2 + 8; if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('P', $__astroCompiler_M, $t1)[1];
$t2 = $l1 + 976; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
C7317::f7317($l2, $l1, ord($__astroCompiler_M[$t2]), 1197764);
$t3 = $l2; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$t4 = $l0 + 8; $t5 = unpack('P', $__astroCompiler_M, $t3)[1]; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
__st64($__astroCompiler_M, $t4, $t5);
$t6 = $l0; $t7 = $l3; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
__st64($__astroCompiler_M, $t6, $t7);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
