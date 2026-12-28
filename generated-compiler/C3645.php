<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3645 {
public static function f3645($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroCompiler_G0 - 128) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C3640::f3640(($l2 + 16) & 0xFFFFFFFF, $l1);
$t0 = $l1 + 553; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l3 = ord($__astroCompiler_M[$t0]);
C3646::f3646(($l2 + 96) & 0xFFFFFFFF, $l1);
do {
do {
$t1 = C3647::f3647(($l2 + 104) & 0xFFFFFFFF, 1114404);
$t2 = ($t1 === 0);
if ($t2) { break 1; }
$l4 = 5;
$t3 = C3648::f3648($l1, ($l2 + 96) & 0xFFFFFFFF);
$l5 = $t3;
break 2;
} while (false);
C3519::f3519(($l2 + 8) & 0xFFFFFFFF, $l1);
$t4 = $l2 + 12; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l5 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l2 + 8; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$l4 = ord($__astroCompiler_M[$t5]);
} while (false);
do {
do {
$t6 = $l1 + 312; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = ((unpack('V', $__astroCompiler_M, $t6)[1]) === 0);
if ($t7) { break 1; }
$t8 = $l1 + 553; $t9 = $l3; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255);
C3614::f3614($l1, ($l2 + 16) & 0xFFFFFFFF);
$l4 = 255;
break 2;
} while (false);
C3642::f3642(($l2 + 16) & 0xFFFFFFFF);
} while (false);
$t10 = $l0 + 4; $t11 = $l5; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0; $t13 = $l4; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255);
$__astroCompiler_G0 = ($l2 + 128) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
