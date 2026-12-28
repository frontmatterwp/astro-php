<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C8964 {
public static function f8964($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l4 = ($__astroCompiler_G0 - 96) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$t0 = $l4 + 40; $t1 = 0; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
__st64($__astroCompiler_M, $t0, $t1);
$t2 = $l4 + 32; $t3 = 8387220255154660723; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
__st64($__astroCompiler_M, $t2, $t3);
$t4 = $l4 + 24; $t5 = 7237128888997146477; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
__st64($__astroCompiler_M, $t4, $t5);
$t6 = $l4 + 16; $t7 = 7816392313619706465; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
__st64($__astroCompiler_M, $t6, $t7);
$t8 = $l4 + 8; $t9 = 8317987319222330741; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
__st64($__astroCompiler_M, $t8, $t9);
$t10 = $l4 + 48; $t11 = 0; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
__st64($__astroCompiler_M, $t10, $t11);
$t12 = $l4 + 56; $t13 = 0; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
$t14 = $l4 + 64; $t15 = 0; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
__st64($__astroCompiler_M, $t14, $t15);
C10333::f10333(($l4 + 8) & 0xFFFFFFFF, $l1, $l2);
$t16 = C10394::f10394(($l4 + 8) & 0xFFFFFFFF);
$l5 = $t16;
$t17 = C10891::f10891($l4);
$l2 = $t17;
$t18 = $l4 + 88; $t19 = $l5; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
C11390::f11390(($l4 + 76) & 0xFFFFFFFF, $l2, ($l4 + 88) & 0xFFFFFFFF, 4);
do {
do {
$t20 = ($l3 === 0);
if ($t20) { break 1; }
do {
$t21 = $l4 + 84; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = ((unpack('V', $__astroCompiler_M, $t21)[1]) === 0);
if ($t22) { break 1; }
$t23 = $l4 + 80; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = (unpack('V', $__astroCompiler_M, $t23)[1]); if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$t25 = (((((ord($__astroCompiler_M[$t24])) + 4294967248) & 0xFFFFFFFF) & 255) >= 10);
if ($t25) { break 2; }
$t26 = $l4 + 92; $t27 = 301; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l4 + 88; $t29 = ($l4 + 76) & 0xFFFFFFFF; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
C10430::f10430($l0, 1048662, ($l4 + 88) & 0xFFFFFFFF);
C7461::f7461(($l4 + 76) & 0xFFFFFFFF);
break 3;
} while (false);
C11779::f11779(0, 0, 1215768);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t30 = $l4 + 84; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$t31 = $l0 + 8; $t32 = unpack('V', $__astroCompiler_M, $t30)[1]; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l4 + 76; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
$t34 = $l0; $t35 = unpack('P', $__astroCompiler_M, $t33)[1]; if ($t34 < 0 || $t34 + 8 > $__astroCompiler_N) __oob($t34);
__st64($__astroCompiler_M, $t34, $t35);
} while (false);
$__astroCompiler_G0 = ($l4 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
