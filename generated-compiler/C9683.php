<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9683 {
public static function f9683($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l5 = 0;
$l6 = 0;
$l5 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
do {
do {
do {
do {
$t0 = ($l0 != (0.0));
if ($t0) { break 1; }
$l6 = 0;
$t1 = (__s32((unpack('V', pack('g', $l0))[1])) < __s32(0));
if ($t1) { break 2; }
} while (false);
$t2 = (((int)(($l0 >= (0.0)))) === 0);
if ($t2) { break 2; }
$t3 = ($l3 === 0);
if ($t3) { break 2; }
C7380::f7380($l4, 1204932, 1);
break 2;
} while (false);
C7380::f7380($l4, 1204935, 2);
break 2;
} while (false);
$l6 = 1;
do {
$t4 = (($l1 & 1) === 0);
if ($t4) { break 1; }
$t5 = $l5 + 4; $t6 = $l2; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l5 + 12; $t8 = 6; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l5 + 8; $t10 = ($l5 + 4) & 0xFFFFFFFF; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = C11413::f11413($l4, 1050647, ($l5 + 8) & 0xFFFFFFFF);
$l6 = $t11;
break 2;
} while (false);
C9684::f9684($l5, $l0, $l4);
$t12 = $l5; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$l1 = ord($__astroCompiler_M[$t12]);
$t13 = ($l1 === 2);
if ($t13) { break 1; }
$l6 = 0;
$t14 = ((__f32($l0 - (__ftrunc($l0)))) != (0.0));
if ($t14) { break 1; }
$t15 = $l5 + 1; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$t16 = (((ord($__astroCompiler_M[$t15])) & 255) !== $l1);
if ($t16) { break 1; }
$t17 = $l1 & 1;
if ($t17) { break 1; }
C7380::f7380($l4, 1204933, 2);
} while (false);
$__astroCompiler_G0 = ($l5 + 16) & 0xFFFFFFFF;
return $l6;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
