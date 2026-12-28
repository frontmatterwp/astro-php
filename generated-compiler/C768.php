<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C768 {
public static function f768($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
do {
$t0 = ($l0 < 128);
if ($t0) { break 1; }
$l2 = ($l0 & 63) | 4294967168;
$l3 = $l0 >> (6 & 31);
do {
$t1 = ($l0 >= 2048);
if ($t1) { break 1; }
$t2 = $l1 + 1; $t3 = $l2; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255);
$t4 = $l1; $t5 = $l3 | 192; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255);
return;
} while (false);
$l4 = $l0 >> (12 & 31);
$l3 = ($l3 & 63) | 4294967168;
do {
$t6 = ($l0 > 65535);
if ($t6) { break 1; }
$t7 = $l1 + 2; $t8 = $l2; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255);
$t9 = $l1 + 1; $t10 = $l3; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255);
$t11 = $l1; $t12 = $l4 | 224; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255);
return;
} while (false);
$t13 = $l1 + 3; $t14 = $l2; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255);
$t15 = $l1 + 2; $t16 = $l3; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255);
$t17 = $l1 + 1; $t18 = ($l4 & 63) | 4294967168; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255);
$t19 = $l1; $t20 = ($l0 >> (18 & 31)) | 4294967280; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255);
return;
} while (false);
$t21 = $l1; $t22 = $l0; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
