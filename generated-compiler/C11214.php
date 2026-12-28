<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11214 {
public static function f11214($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$l3 = ($l1 + 4) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = unpack('V', $__astroCompiler_M, $t0)[1];
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 4; } else { break 1; }
} while (false);
C11036::f11036($l2, $l3);
$t2 = $l2 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l0 + 12; $t4 = unpack('g', $__astroCompiler_M, $t2)[1]; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
__stb($__astroCompiler_M, $t3, pack('g', $t4));
$t5 = $l2 + 8; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = $l0 + 8; $t7 = __f32((unpack('g', $__astroCompiler_M, $t5)[1]) * (255.0)); if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
__stb($__astroCompiler_M, $t6, pack('g', $t7));
$t8 = $l2 + 4; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = $l0 + 4; $t10 = __f32((unpack('g', $__astroCompiler_M, $t8)[1]) * (255.0)); if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
__stb($__astroCompiler_M, $t9, pack('g', $t10));
$t11 = $l2; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = $l0; $t13 = __f32((unpack('g', $__astroCompiler_M, $t11)[1]) * (255.0)); if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
__stb($__astroCompiler_M, $t12, pack('g', $t13));
break 4;
} while (false);
C11040::f11040($l2, $l3);
$t14 = $l2 + 12; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = $l0 + 12; $t16 = unpack('g', $__astroCompiler_M, $t14)[1]; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
__stb($__astroCompiler_M, $t15, pack('g', $t16));
$t17 = $l2 + 8; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = $l0 + 8; $t19 = __f32((unpack('g', $__astroCompiler_M, $t17)[1]) * (255.0)); if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
__stb($__astroCompiler_M, $t18, pack('g', $t19));
$t20 = $l2 + 4; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = $l0 + 4; $t22 = __f32((unpack('g', $__astroCompiler_M, $t20)[1]) * (255.0)); if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
__stb($__astroCompiler_M, $t21, pack('g', $t22));
$t23 = $l2; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = $l0; $t25 = __f32((unpack('g', $__astroCompiler_M, $t23)[1]) * (255.0)); if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
__stb($__astroCompiler_M, $t24, pack('g', $t25));
break 3;
} while (false);
C11073::f11073($l2, $l3);
$t26 = $l2 + 12; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$t27 = $l0 + 12; $t28 = unpack('g', $__astroCompiler_M, $t26)[1]; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
__stb($__astroCompiler_M, $t27, pack('g', $t28));
$t29 = $l2 + 8; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$t30 = $l0 + 8; $t31 = __f32((unpack('g', $__astroCompiler_M, $t29)[1]) * (255.0)); if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
__stb($__astroCompiler_M, $t30, pack('g', $t31));
$t32 = $l2 + 4; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$t33 = $l0 + 4; $t34 = __f32((unpack('g', $__astroCompiler_M, $t32)[1]) * (255.0)); if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
__stb($__astroCompiler_M, $t33, pack('g', $t34));
$t35 = $l2; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$t36 = $l0; $t37 = __f32((unpack('g', $__astroCompiler_M, $t35)[1]) * (255.0)); if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
__stb($__astroCompiler_M, $t36, pack('g', $t37));
break 2;
} while (false);
C10051::f10051($l0, $l3);
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
