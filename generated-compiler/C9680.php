<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9680 {
public static function f9680($l0, $l1, $l2, $l3, $l4) {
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
$t4 = C7378::f7378($l4, 1204932, 1);
break 2;
} while (false);
$t5 = C7378::f7378($l4, 1204935, 2);
break 2;
} while (false);
$l6 = 1;
do {
$t6 = (($l1 & 1) === 0);
if ($t6) { break 1; }
$t7 = $l5 + 4; $t8 = $l2; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l5 + 12; $t10 = 6; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l5 + 8; $t12 = ($l5 + 4) & 0xFFFFFFFF; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = C9681::f9681($l4, 1050647, ($l5 + 8) & 0xFFFFFFFF);
$l6 = $t13;
break 2;
} while (false);
C9682::f9682($l5, $l0, $l4);
$t14 = $l5; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$l1 = ord($__astroCompiler_M[$t14]);
$t15 = ($l1 === 2);
if ($t15) { break 1; }
$l6 = 0;
$t16 = ((__f32($l0 - (__ftrunc($l0)))) != (0.0));
if ($t16) { break 1; }
$t17 = $l5 + 1; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$t18 = (((ord($__astroCompiler_M[$t17])) & 255) !== $l1);
if ($t18) { break 1; }
$t19 = $l1 & 1;
if ($t19) { break 1; }
$t20 = C7378::f7378($l4, 1204933, 2);
} while (false);
$__astroCompiler_G0 = ($l5 + 16) & 0xFFFFFFFF;
return $l6;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
