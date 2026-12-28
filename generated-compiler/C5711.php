<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5711 {
public static function f5711($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l2; if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
$t2 = $l0; $t3 = unpack('P', $__astroCompiler_M, $t1)[1]; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
__st64($__astroCompiler_M, $t2, $t3);
$t4 = $l2 + 8; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
$t5 = $l0 + 8; $t6 = unpack('P', $__astroCompiler_M, $t4)[1]; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
__st64($__astroCompiler_M, $t5, $t6);
$t7 = $l1 + 8; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l0 = ((unpack('V', $__astroCompiler_M, $t7)[1]) + 4294967295) & 0xFFFFFFFF;
$t8 = $l1 + 8; $t9 = $l0; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$l0 = ($l2 + (($l0 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t10 = $l0 + 8; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
$l3 = unpack('P', $__astroCompiler_M, $t10)[1];
$t11 = $l0; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$t12 = $l2; $t13 = unpack('P', $__astroCompiler_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
$t14 = $l2 + 8; $t15 = $l3; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
__st64($__astroCompiler_M, $t14, $t15);
C5712::f5712($l1);
C292::f292($l1);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
