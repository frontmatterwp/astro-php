<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7463 {
public static function f7463($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
do {
$t0 = (__s32($l0) > __s32(4294967295));
if ($t0) { break 1; }
$t1 = $l1; $t2 = 45; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255);
$l0 = (0 - $l0) & 0xFFFFFFFF;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
} while (false);
do {
do {
$t3 = ($l0 > 99);
if ($t3) { break 1; }
do {
$t4 = ($l0 > 9);
if ($t4) { break 1; }
$t5 = $l1; $t6 = $l0 | 48; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255);
$l0 = 1;
break 3;
} while (false);
$t7 = (($l0 << (1 & 31)) & 0xFFFFFFFF) + 1233724; if ($t7 < 0 || $t7 + 2 > $__astroCompiler_N) __oob($t7);
$t8 = $l1; $t9 = (ord($__astroCompiler_M[$t7]) | (ord($__astroCompiler_M[$t7 + 1]) << 8)); if ($t8 < 0 || $t8 + 2 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255);
$l0 = 2;
break 2;
} while (false);
$l2 = __divu($l0, 100);
$t10 = $l1; $t11 = ($l2 + 48) & 0xFFFFFFFF; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255);
$t12 = (((($l0 - (__mul32($l2, 100))) & 0xFFFFFFFF) << (1 & 31)) & 0xFFFFFFFF) + 1233724; if ($t12 < 0 || $t12 + 2 > $__astroCompiler_N) __oob($t12);
$t13 = $l1 + 1; $t14 = (ord($__astroCompiler_M[$t12]) | (ord($__astroCompiler_M[$t12 + 1]) << 8)); if ($t13 < 0 || $t13 + 2 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255);
$l0 = 3;
} while (false);
return ($l1 + $l0) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
