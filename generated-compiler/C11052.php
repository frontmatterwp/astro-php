<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11052 {
public static function f11052($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0.0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C11113::f11113(($l2 + 16) & 0xFFFFFFFF, $l1);
C11050::f11050($l2, ($l2 + 16) & 0xFFFFFFFF);
$t0 = $l2 + 28; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 12; $t2 = unpack('g', $__astroCompiler_M, $t0)[1]; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
__stb($__astroCompiler_M, $t1, pack('g', $t2));
$t3 = $l2; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = $l0; $t5 = unpack('g', $__astroCompiler_M, $t3)[1]; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
__stb($__astroCompiler_M, $t4, pack('g', $t5));
$t6 = $l2 + 24; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l3 = unpack('g', $__astroCompiler_M, $t6)[1];
$t7 = $l2 + 20; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l4 = unpack('g', $__astroCompiler_M, $t7)[1];
$t8 = $l2 + 16; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l5 = unpack('g', $__astroCompiler_M, $t8)[1];
$l5 = (($l5 != $l5)) ? $l4 : $l5;
$l4 = (($l4 != $l4)) ? $l5 : $l4;
$l6 = (($l5 < $l4)) ? $l5 : $l4;
$l6 = (($l6 != $l6)) ? $l3 : $l6;
$l1 = (int)(($l3 != $l3));
$l7 = ($l1) ? $l6 : $l3;
$t9 = $l0 + 4; $t10 = __f32(((($l6 < $l7)) ? $l6 : $l7) * (100.0)); if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
__stb($__astroCompiler_M, $t9, pack('g', $t10));
$l5 = (($l5 > $l4)) ? $l5 : $l4;
$l5 = (($l5 != $l5)) ? $l3 : $l5;
$l3 = ($l1) ? $l5 : $l3;
$t11 = $l0 + 8; $t12 = __f32((__f32((1.0) - ((($l5 > $l3)) ? $l5 : $l3))) * (100.0)); if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
__stb($__astroCompiler_M, $t11, pack('g', $t12));
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
