<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C8895 {
public static function f8895($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C10043::f10043(($l2 + 16) & 0xFFFFFFFF, $l1);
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
$l5 = 0.0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l6 = $l4;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t5 = ((__f32($l6 - $l5)) > (9.999999747378752E-6));
if ($t5) { break 1; }
C10044::f10044($l0, ($l2 + 16) & 0xFFFFFFFF);
break 7;
} while (false);
$l4 = __f32((__f32($l6 + $l5)) * (0.5));
$t6 = $l2 + 20; $t7 = $l4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
__stb($__astroCompiler_M, $t6, pack('g', $t7));
C10044::f10044($l2, ($l2 + 16) & 0xFFFFFFFF);
$t8 = $l2 + 8; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l3 = unpack('g', $__astroCompiler_M, $t8)[1];
do {
do {
$t9 = $l2 + 4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l7 = unpack('g', $__astroCompiler_M, $t9)[1];
$t10 = (((int)(($l7 >= (0.0)))) === 0);
if ($t10) { break 1; }
$t11 = (((int)(($l7 <= (100.0)))) === 0);
if ($t11) { break 1; }
$t12 = (((int)(($l3 >= (0.0)))) === 0);
if ($t12) { break 1; }
$t13 = ($l3 <= (100.0));
if ($t13) { break 2; }
} while (false);
$t14 = $l2; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = C11685::f11685(unpack('g', $__astroCompiler_M, $t14)[1], 360.0);
$t16 = $l0; $t17 = $t15; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
__stb($__astroCompiler_M, $t16, pack('g', $t17));
$t18 = $l2 + 12; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l6 = unpack('g', $__astroCompiler_M, $t18)[1];
$l6 = (($l6 < (0.0))) ? (0.0) : $l6;
$t19 = $l0 + 12; $t20 = (($l6 > (1.0))) ? (1.0) : $l6; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
__stb($__astroCompiler_M, $t19, pack('g', $t20));
$l3 = (($l3 < (0.0))) ? (0.0) : $l3;
$t21 = $l0 + 8; $t22 = (($l3 > (100.0))) ? (100.0) : $l3; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
__stb($__astroCompiler_M, $t21, pack('g', $t22));
$l3 = (($l7 < (0.0))) ? (0.0) : $l7;
$t23 = $l0 + 4; $t24 = (($l3 > (100.0))) ? (100.0) : $l3; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
__stb($__astroCompiler_M, $t23, pack('g', $t24));
$t25 = C10029::f10029($l0, ($l2 + 16) & 0xFFFFFFFF);
$t26 = (((int)(($t25 < (0.019999999552965164)))) === 0);
if ($t26) { continue 3; }
break 7;
} while (false);
$l5 = $l4;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t27 = $l2 + 28; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$t28 = $l2 + 12; $t29 = unpack('g', $__astroCompiler_M, $t27)[1]; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
__stb($__astroCompiler_M, $t28, pack('g', $t29));
$t30 = $l2 + 8; $t31 = 0; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l2; $t33 = 1065353216; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
__st64($__astroCompiler_M, $t32, $t33);
break 2;
} while (false);
$t34 = $l2 + 28; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$t35 = $l2 + 12; $t36 = unpack('g', $__astroCompiler_M, $t34)[1]; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
__stb($__astroCompiler_M, $t35, pack('g', $t36));
$t37 = $l2 + 8; $t38 = 0; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l2; $t40 = 0; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
__st64($__astroCompiler_M, $t39, $t40);
} while (false);
C10044::f10044($l0, $l2);
} while (false);
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
