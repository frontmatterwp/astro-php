<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C980 {
public static function f980($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l2 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C235::f235($l2, $l1);
$t0 = $l2; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l2 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
C954::f954(($l2 + 12) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t0)[1], unpack('V', $__astroCompiler_M, $t1)[1], 15);
C981::f981(($l2 + 24) & 0xFFFFFFFF, ($l2 + 12) & 0xFFFFFFFF);
C7423::f7423($l1);
$t2 = $l2 + 40; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
$t3 = $l1 + 16; $t4 = unpack('P', $__astroCompiler_M, $t2)[1]; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
__st64($__astroCompiler_M, $t3, $t4);
$t5 = $l2 + 32; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
$t6 = $l1 + 8; $t7 = unpack('P', $__astroCompiler_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
__st64($__astroCompiler_M, $t6, $t7);
$t8 = $l2 + 24; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$t9 = $l1; $t10 = unpack('P', $__astroCompiler_M, $t8)[1]; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
__st64($__astroCompiler_M, $t9, $t10);
$__astroCompiler_G0 = ($l2 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
