<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11078 {
public static function f11078($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0.0;
$l4 = 0.0;
$l5 = 0.0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C11024::f11024($l2, $l1);
$t0 = $l2 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('g', $__astroCompiler_M, $t0)[1];
$t1 = $l2 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('g', $__astroCompiler_M, $t1)[1];
do {
do {
$t2 = $l2; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l5 = __f32(__fdiv((unpack('g', $__astroCompiler_M, $t2)[1]), (0.9642956256866455)));
$t3 = ($l5 > (0.008856452070176601));
if ($t3) { break 1; }
$l5 = __f32(__fdiv((__f32((__f32($l5 * (903.2963256835938))) + (16.0))), (116.0)));
break 2;
} while (false);
$t4 = C11670::f11670($l5);
$l5 = $t4;
} while (false);
$l3 = __f32(__fdiv($l3, (0.8251045346260071)));
do {
do {
$t5 = ($l4 > (0.008856452070176601));
if ($t5) { break 1; }
$l4 = __f32(__fdiv((__f32((__f32($l4 * (903.2963256835938))) + (16.0))), (116.0)));
break 2;
} while (false);
$t6 = C11670::f11670($l4);
$l4 = $t6;
} while (false);
do {
do {
$t7 = ($l3 > (0.008856452070176601));
if ($t7) { break 1; }
$l3 = __f32(__fdiv((__f32((__f32($l3 * (903.2963256835938))) + (16.0))), (116.0)));
break 2;
} while (false);
$t8 = C11670::f11670($l3);
$l3 = $t8;
} while (false);
$t9 = $l2 + 12; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = $l0 + 12; $t11 = unpack('g', $__astroCompiler_M, $t9)[1]; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
__stb($__astroCompiler_M, $t10, pack('g', $t11));
$t12 = $l0 + 8; $t13 = __f32((__f32($l4 - $l3)) * (200.0)); if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
__stb($__astroCompiler_M, $t12, pack('g', $t13));
$t14 = $l0 + 4; $t15 = __f32((__f32($l5 - $l4)) * (500.0)); if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
__stb($__astroCompiler_M, $t14, pack('g', $t15));
$t16 = $l0; $t17 = __f32((__f32($l4 * (116.0))) + (-16.0)); if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
__stb($__astroCompiler_M, $t16, pack('g', $t17));
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
