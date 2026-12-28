<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4842 {
public static function f4842($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
$t0 = $l2 + 36; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = $l1 + 401; $t2 = (ord($__astroCompiler_M[$t0])) ? 39 : 34; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255);
$t3 = $l2 + 28; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l3 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l2 + 38; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$l4 = ord($__astroCompiler_M[$t4]);
C20::f20(($l1 + 160) & 0xFFFFFFFF);
$t5 = $l1 + 176; $t6 = $l4; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255);
$t7 = $l1 + 172; $t8 = $l3; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l1 + 168; $t10 = 0; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l1 + 160; $t12 = 4294967296; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
__st64($__astroCompiler_M, $t11, $t12);
$l3 = ($l1 + 180) & 0xFFFFFFFF;
C4724::f4724($l3);
__copy($__astroCompiler_M, $l3, $l2, 40);
__copy($__astroCompiler_M, $l0, $l1, 404);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
