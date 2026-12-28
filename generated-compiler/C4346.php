<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4346 {
public static function f4346($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l6 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l6;
C4175::f4175(($l6 + 16) & 0xFFFFFFFF, $l1, 6);
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 25);
if ($t1) { break 1; }
$l7 = ($l1 + 320) & 0xFFFFFFFF;
$t2 = $l6 + 44; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = C5962::f5962(ord($__astroCompiler_M[$t2]));
$l8 = $t3;
$t4 = $l6 + 20; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l9 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l6 + 16; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l10 = unpack('V', $__astroCompiler_M, $t5)[1];
do {
do {
$t6 = $l8;
if ($t6) { break 1; }
$t7 = C4376::f4376($l10, $l9);
$l8 = $t7;
break 2;
} while (false);
$t8 = C4377::f4377($l10, $l9);
$l8 = $t8;
} while (false);
C3573::f3573($l7, $l8);
} while (false);
$t9 = C3648::f3648($l1, ($l6 + 16) & 0xFFFFFFFF);
C4341::f4341(($l6 + 8) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $t9, $l5);
$t10 = $l6 + 8; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$l1 = ord($__astroCompiler_M[$t10]);
$t11 = $l6 + 12; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = $l0 + 4; $t13 = unpack('V', $__astroCompiler_M, $t11)[1]; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l0; $t15 = $l1; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255);
$__astroCompiler_G0 = ($l6 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
