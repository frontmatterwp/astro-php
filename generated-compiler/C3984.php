<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3984 {
public static function f3984($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
$t0 = $l1 + 72; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l3 = ((unpack('P', $__astroCompiler_M, $t0)[1]) & -256) | ($l2 & 255);
$t1 = $l1 + 72; $t2 = $l3; if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
__st64($__astroCompiler_M, $t1, $t2);
$t3 = $l0 + 8; $t4 = $l3; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
__st64($__astroCompiler_M, $t3, $t4);
$t5 = $l1 + 56; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = $l1 + 48; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l1 + 64; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l4 = (((((unpack('V', $__astroCompiler_M, $t5)[1]) - (unpack('V', $__astroCompiler_M, $t6)[1])) & 0xFFFFFFFF)) << (32 & 63)) | (unpack('V', $__astroCompiler_M, $t7)[1]);
$t8 = $l1 + 64; $t9 = $l4; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
__st64($__astroCompiler_M, $t8, $t9);
$t10 = $l0; $t11 = $l4; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
__st64($__astroCompiler_M, $t10, $t11);
C3987::f3987(($l1 + 176) & 0xFFFFFFFF, $l4, $l3);
$t12 = $l1 + 72; $t13 = 0; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
$t14 = $l1 + 64; $t15 = 0; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
__st64($__astroCompiler_M, $t14, $t15);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
