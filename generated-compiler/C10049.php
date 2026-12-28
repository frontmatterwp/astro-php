<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10049 {
public static function f10049($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0.0;
$l4 = 0.0;
$l5 = 0.0;
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C10050::f10050(($l2 + 16) & 0xFFFFFFFF, $l1);
do {
do {
do {
do {
$t0 = $l2 + 16; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('g', $__astroCompiler_M, $t0)[1];
$t1 = ($l3 > (1.0));
if ($t1) { break 1; }
$t2 = ((abs((__f32($l3 + (-1.0))))) < (9.999999747378752E-6));
if ($t2) { break 1; }
$t3 = ($l3 < (9.999999747378752E-6));
if ($t3) { break 2; }
$t4 = $l2 + 20; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l4 = unpack('g', $__astroCompiler_M, $t4)[1];
$l3 = 0.0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t5 = ((__f32($l4 - $l3)) > (9.999999747378752E-6));
if ($t5) { break 1; }
C10051::f10051($l0, ($l2 + 16) & 0xFFFFFFFF);
break 6;
} while (false);
$l5 = __f32((__f32($l4 + $l3)) * (0.5));
$t6 = $l2 + 20; $t7 = $l5; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
__stb($__astroCompiler_M, $t6, pack('g', $t7));
C10051::f10051($l2, ($l2 + 16) & 0xFFFFFFFF);
do {
$t8 = C10052::f10052($l2);
$t9 = $t8;
if ($t9) { break 1; }
$t10 = $l2 + 12; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l4 = unpack('g', $__astroCompiler_M, $t10)[1];
$l4 = (($l4 < (0.0))) ? (0.0) : $l4;
$t11 = $l0 + 12; $t12 = (($l4 > (1.0))) ? (1.0) : $l4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
__stb($__astroCompiler_M, $t11, pack('g', $t12));
$t13 = $l2 + 8; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l4 = unpack('g', $__astroCompiler_M, $t13)[1];
$l4 = (($l4 < (0.0))) ? (0.0) : $l4;
$t14 = $l0 + 8; $t15 = (($l4 > (255.0))) ? (255.0) : $l4; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
__stb($__astroCompiler_M, $t14, pack('g', $t15));
$t16 = $l2 + 4; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l4 = unpack('g', $__astroCompiler_M, $t16)[1];
$l4 = (($l4 < (0.0))) ? (0.0) : $l4;
$t17 = $l0 + 4; $t18 = (($l4 > (255.0))) ? (255.0) : $l4; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
__stb($__astroCompiler_M, $t17, pack('g', $t18));
$t19 = $l2; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l4 = unpack('g', $__astroCompiler_M, $t19)[1];
$l4 = (($l4 < (0.0))) ? (0.0) : $l4;
$t20 = $l0; $t21 = (($l4 > (255.0))) ? (255.0) : $l4; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
__stb($__astroCompiler_M, $t20, pack('g', $t21));
$l4 = $l5;
$t22 = C10033::f10033($l0, ($l2 + 16) & 0xFFFFFFFF);
$t23 = (((int)(($t22 < (0.019999999552965164)))) === 0);
if ($t23) { continue 2; }
break 6;
} while (false);
$l3 = $l5;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t24 = $l2 + 28; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$t25 = $l2 + 12; $t26 = unpack('g', $__astroCompiler_M, $t24)[1]; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
__stb($__astroCompiler_M, $t25, pack('g', $t26));
$t27 = $l2 + 8; $t28 = 0; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l2; $t30 = 1065353216; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
__st64($__astroCompiler_M, $t29, $t30);
break 2;
} while (false);
$t31 = $l2 + 28; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$t32 = $l2 + 12; $t33 = unpack('g', $__astroCompiler_M, $t31)[1]; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
__stb($__astroCompiler_M, $t32, pack('g', $t33));
$t34 = $l2 + 8; $t35 = 0; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l2; $t37 = 0; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
__st64($__astroCompiler_M, $t36, $t37);
} while (false);
C10051::f10051($l0, $l2);
} while (false);
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
