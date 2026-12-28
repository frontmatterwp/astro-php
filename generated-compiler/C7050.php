<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7050 {
public static function f7050($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l1; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l5 = unpack('P', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 24; if ($t1 < 0 || $t1 + 2 > $__astroCompiler_N) __oob($t1);
$l4 = (ord($__astroCompiler_M[$t1]) | (ord($__astroCompiler_M[$t1 + 1]) << 8));
C7018::f7018(($l3 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF, $l2);
$t2 = $l3 + 8; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
$l6 = unpack('P', $__astroCompiler_M, $t2)[1];
C7017::f7017($l3, ($l1 + 16) & 0xFFFFFFFF, $l2);
$t3 = $l3; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$l7 = unpack('P', $__astroCompiler_M, $t3)[1];
$t4 = $l0 + 24; $t5 = $l4; if ($t4 < 0 || $t4 + 2 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255);
$t6 = $l0 + 16; $t7 = $l7; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
__st64($__astroCompiler_M, $t6, $t7);
$t8 = $l0 + 8; $t9 = $l6; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
__st64($__astroCompiler_M, $t8, $t9);
$t10 = $l0; $t11 = $l5; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
__st64($__astroCompiler_M, $t10, $t11);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
