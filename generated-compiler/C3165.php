<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3165 {
public static function f3165($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l10 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l10;
do {
do {
$l11 = $l4 & 255;
$t0 = ($l11 === 0);
if ($t0) { break 1; }
C2819::f2819(($l10 + 64) & 0xFFFFFFFF, $l5, $l6, 0, $l9);
$t1 = $l10 + 76; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l6 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l10 + 72; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l5 = ord($__astroCompiler_M[$t2]);
$t3 = $l10 + 68; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l12 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l10 + 64; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$l13 = ord($__astroCompiler_M[$t4]);
do {
$t5 = ($l11 > 12);
if ($t5) { break 1; }
C3156::f3156(($l10 + 56) & 0xFFFFFFFF, $l1, 0, 0, $l5, $l6, 0, $l9);
$l6 = 15;
$t6 = $l9 + 352; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l10 + 60; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
C2774::f2774(($l10 + 48) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t6)[1], 0, 0, 15, unpack('V', $__astroCompiler_M, $t7)[1], ($l4 + 7) & 0xFFFFFFFF, $l7, $l8);
$t8 = $l10 + 52; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
C3158::f3158(($l10 + 40) & 0xFFFFFFFF, $l1, $l2, $l3, $l13, $l12, 14, unpack('V', $__astroCompiler_M, $t8)[1], $l9);
$t9 = $l10 + 44; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l9 = unpack('V', $__astroCompiler_M, $t9)[1];
break 3;
} while (false);
C3156::f3156(($l10 + 32) & 0xFFFFFFFF, $l1, 0, 0, $l13, $l12, 0, $l9);
$t10 = $l10 + 36; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l11 = unpack('V', $__astroCompiler_M, $t10)[1];
C3158::f3158(($l10 + 24) & 0xFFFFFFFF, $l1, $l2, $l3, $l5, $l6, $l7, $l8, $l9);
$t11 = $l9 + 352; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = $l10 + 28; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
C2777::f2777(($l10 + 16) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t11)[1], $l2, $l3, 15, $l11, ($l4 + 4294967283) & 0xFFFFFFFF, 15, unpack('V', $__astroCompiler_M, $t12)[1]);
$l6 = 21;
$t13 = $l10 + 20; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l9 = unpack('V', $__astroCompiler_M, $t13)[1];
break 2;
} while (false);
C3158::f3158(($l10 + 8) & 0xFFFFFFFF, $l1, $l2, $l3, $l5, $l6, $l7, $l8, $l9);
$l6 = 15;
$t14 = $l10 + 12; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l9 = unpack('V', $__astroCompiler_M, $t14)[1];
} while (false);
$t15 = $l0; $t16 = $l6; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255);
$t17 = $l0 + 4; $t18 = $l9; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$__astroCompiler_G0 = ($l10 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
