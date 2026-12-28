<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9675 {
public static function f9675($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
$l3 = $l0 & 255;
$t0 = ($l3 < 16);
if ($t0) { break 1; }
$t1 = $l2 + 15; $t2 = 32; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255);
$t3 = $l2 + 12; $t4 = 92; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255);
$t5 = 0 + 1223252; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l4 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = (($l4 + ($l0 & 15)) & 0xFFFFFFFF); if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = $l2 + 14; $t8 = ord($__astroCompiler_M[$t6]); if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255);
$l3 = 4;
$t9 = (($l4 + (($l0 & 240) >> (4 & 31))) & 0xFFFFFFFF); if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = $l2 + 13; $t11 = ord($__astroCompiler_M[$t9]); if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255);
$l0 = ($l2 + 12) & 0xFFFFFFFF;
break 2;
} while (false);
$t12 = $l2 + 11; $t13 = 32; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255);
$t14 = $l2 + 9; $t15 = 92; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255);
$t16 = 0 + 1223252; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = (((unpack('V', $__astroCompiler_M, $t16)[1]) + $l3) & 0xFFFFFFFF); if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$t18 = $l2 + 10; $t19 = ord($__astroCompiler_M[$t17]); if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255);
$l3 = 3;
$l0 = ($l2 + 9) & 0xFFFFFFFF;
} while (false);
$t20 = C9676::f9676($l1, $l0, $l3);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return 0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
