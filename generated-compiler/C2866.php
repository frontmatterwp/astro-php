<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2866 {
public static function f2866($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
do {
$t0 = ((abs($l1)) == (INF));
if ($t0) { break 1; }
do {
$t1 = ($l1 < (0.0));
if ($t1) { break 1; }
$l4 = 2;
$t2 = C2867::f2867($l1, $l2);
$l5 = $t2;
break 4;
} while (false);
$l4 = 2;
$t3 = C2867::f2867(-$l1, $l2);
$l5 = $t3;
break 2;
} while (false);
$t4 = $l2 + 352; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
C2507::f2507(($l3 + 20) & 0xFFFFFFFF, 1095976, 8, unpack('V', $__astroCompiler_M, $t4)[1]);
$t5 = $l2 + 308; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l4 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l3 + 28; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l3 + 40; $t8 = unpack('V', $__astroCompiler_M, $t6)[1]; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l3 + 20; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
$t10 = $l3 + 32; $t11 = unpack('P', $__astroCompiler_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
__st64($__astroCompiler_M, $t10, $t11);
$t12 = C5774::f5774(($l2 + 224) & 0xFFFFFFFF, $l4, ($l3 + 32) & 0xFFFFFFFF);
C2508::f2508(($l3 + 8) & 0xFFFFFFFF, $l2, 0, 0, ($l3 + 20) & 0xFFFFFFFF, $t12, 1);
$t13 = $l3 + 12; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l5 = unpack('V', $__astroCompiler_M, $t13)[1];
$l4 = 7;
$t14 = (((int)(($l1 < (0.0)))) === 0);
if ($t14) { break 2; }
} while (false);
$t15 = $l2 + 352; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = C2771::f2771(unpack('V', $__astroCompiler_M, $t15)[1], 1, $l4, $l5);
$l5 = $t16;
$l4 = 28;
} while (false);
$t17 = $l0 + 4; $t18 = $l5; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0; $t20 = $l4; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255);
$__astroCompiler_G0 = ($l3 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
