<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11050 {
public static function f11050($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0.0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C11113::f11113($l2, $l1);
$t0 = $l2 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('g', $__astroCompiler_M, $t0)[1];
$t1 = $l2 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('g', $__astroCompiler_M, $t1)[1];
$t2 = $l2; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l5 = unpack('g', $__astroCompiler_M, $t2)[1];
$l6 = (($l5 != $l5)) ? $l4 : $l5;
$l7 = (($l4 != $l4)) ? $l6 : $l4;
$l8 = (($l6 < $l7)) ? $l6 : $l7;
$l8 = (($l8 != $l8)) ? $l3 : $l8;
$l1 = (int)(($l3 != $l3));
$l9 = ($l1) ? $l8 : $l3;
$l9 = (($l8 < $l9)) ? $l8 : $l9;
$l6 = (($l6 > $l7)) ? $l6 : $l7;
$l6 = (($l6 != $l6)) ? $l3 : $l6;
$l7 = ($l1) ? $l6 : $l3;
$l7 = (($l6 > $l7)) ? $l6 : $l7;
$l6 = __f32((__f32($l9 + $l7)) * (0.5));
$l8 = 0.0;
do {
do {
$l9 = __f32($l7 - $l9);
$t3 = ($l9 != (0.0));
if ($t3) { break 1; }
$l3 = NAN;
break 2;
} while (false);
$l8 = 0.0;
do {
$t4 = ($l6 == (0.0));
if ($t4) { break 1; }
$t5 = ($l6 == (1.0));
if ($t5) { break 1; }
$l8 = __f32((1.0) - $l6);
$l10 = (($l6 != $l6)) ? $l8 : $l6;
$l8 = (($l8 != $l8)) ? $l10 : $l8;
$l8 = __f32((__f32(__fdiv((__f32($l7 - $l6)), ((($l10 < $l8)) ? $l10 : $l8)))) * (100.0));
} while (false);
do {
do {
$t6 = ($l7 == $l5);
if ($t6) { break 1; }
do {
do {
$t7 = ($l7 == $l4);
if ($t7) { break 1; }
$t8 = ($l7 == $l3);
if ($t8) { break 2; }
$l3 = NAN;
break 4;
} while (false);
$l3 = __f32((__f32(__fdiv((__f32($l3 - $l5)), $l9))) + (2.0));
break 3;
} while (false);
$l3 = __f32((__f32(__fdiv((__f32($l5 - $l4)), $l9))) + (4.0));
break 2;
} while (false);
$l3 = __f32(((($l4 < $l3)) ? (6.0) : (0.0)) + (__f32(__fdiv((__f32($l4 - $l3)), $l9))));
} while (false);
$l3 = __f32($l3 * (60.0));
} while (false);
$t9 = $l2 + 12; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = $l0 + 12; $t11 = unpack('g', $__astroCompiler_M, $t9)[1]; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
__stb($__astroCompiler_M, $t10, pack('g', $t11));
$t12 = $l0 + 4; $t13 = $l8; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
__stb($__astroCompiler_M, $t12, pack('g', $t13));
$t14 = $l0; $t15 = $l3; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
__stb($__astroCompiler_M, $t14, pack('g', $t15));
$t16 = $l0 + 8; $t17 = __f32($l6 * (100.0)); if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
__stb($__astroCompiler_M, $t16, pack('g', $t17));
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
