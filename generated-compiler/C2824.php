<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2824 {
public static function f2824($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l4 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$t0 = $l2 + 40; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l5 = ord($__astroCompiler_M[$t0]);
do {
do {
do {
$l6 = ($l2 + 8) & 0xFFFFFFFF;
$t1 = C6182::f6182($l6);
$l7 = $t1;
$t2 = $l7; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ((ord($__astroCompiler_M[$t2])) === 50);
if ($t3) { break 1; }
C2825::f2825(($l4 + 40) & 0xFFFFFFFF, $l1, $l7, $l3);
$t4 = $l4 + 44; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l8 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l4 + 40; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$l1 = ord($__astroCompiler_M[$t5]);
$t6 = $l5 & 1;
if ($t6) { break 2; }
$l5 = $l8;
$l9 = $l1;
break 3;
} while (false);
C2838::f2838(($l4 + 8) & 0xFFFFFFFF, $l1, $l7, $l3);
$t7 = $l4 + 12; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l5 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l4 + 8; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$l9 = ord($__astroCompiler_M[$t8]);
$t9 = $l3 + 352; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
C2616::f2616($l4, $l7, unpack('V', $__astroCompiler_M, $t9)[1]);
$t10 = $l4; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$l7 = ord($__astroCompiler_M[$t10]);
$t11 = $l4 + 4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = $l2 + 12; $t13 = unpack('V', $__astroCompiler_M, $t11)[1]; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l2 + 8; $t15 = $l7; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255);
C2814::f2814($l1, $l2, $l3);
break 2;
} while (false);
$l9 = 255;
do {
$t16 = (($l1 & 255) !== 255);
if ($t16) { break 1; }
break 2;
} while (false);
$t17 = C1974::f1974($l7);
$t18 = C6157::f6157($t17);
$l7 = $t18;
$t19 = $l3 + 352; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
C2616::f2616(($l4 + 32) & 0xFFFFFFFF, $l7, unpack('V', $__astroCompiler_M, $t19)[1]);
$l5 = 0;
$t20 = $l4 + 32; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$t21 = $l4 + 36; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
C2819::f2819(($l4 + 48) & 0xFFFFFFFF, ord($__astroCompiler_M[$t20]), unpack('V', $__astroCompiler_M, $t21)[1], 0, $l3);
$t22 = $l4 + 60; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l10 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = $l4 + 56; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$l11 = ord($__astroCompiler_M[$t23]);
$t24 = $l4 + 48; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$l12 = ord($__astroCompiler_M[$t24]);
$t25 = $l4 + 52; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$t26 = $l7 + 4; $t27 = unpack('V', $__astroCompiler_M, $t25)[1]; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l7; $t29 = $l12; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255);
$t30 = $l3 + 352; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
C2616::f2616(($l4 + 24) & 0xFFFFFFFF, $l6, unpack('V', $__astroCompiler_M, $t30)[1]);
$t31 = $l4 + 24; if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$t32 = $l4 + 28; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
C2809::f2809(($l4 + 16) & 0xFFFFFFFF, $l1, $l8, ord($__astroCompiler_M[$t31]), unpack('V', $__astroCompiler_M, $t32)[1], $l3);
$t33 = $l4 + 20; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
C2816::f2816($l2, 18, unpack('V', $__astroCompiler_M, $t33)[1], $l11, $l10, $l3);
} while (false);
$t34 = $l0 + 4; $t35 = $l5; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l0; $t37 = $l9; if ($t36 < 0 || $t36 + 1 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255);
$__astroCompiler_G0 = ($l4 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
