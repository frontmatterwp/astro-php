<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10437 {
public static function f10437($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l6 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l6;
$t0 = C10504::f10504(($l0 + 24) & 0xFFFFFFFF, $l5, 1214204);
$l7 = $t0;
C7346::f7346(($l6 + 24) & 0xFFFFFFFF, $l1, $l2);
C10503::f10503($l6, $l7, ($l6 + 24) & 0xFFFFFFFF);
do {
do {
$t1 = $l6 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = ((unpack('V', $__astroCompiler_M, $t1)[1]) === 4294967295);
if ($t2) { break 1; }
$t3 = $l0 + 36; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l1 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l6 + 20; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l8 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l6; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
$l12 = unpack('P', $__astroCompiler_M, $t5)[1];
$l2 = 0;
$t6 = $l6 + 32; $t7 = 0; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l6 + 24; $t9 = 4294967296; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
__st64($__astroCompiler_M, $t8, $t9);
$t10 = C10436::f10436(($l0 + 12) & 0xFFFFFFFF, $l5, 1211388);
$l7 = $t10;
$t11 = $l7 + 8; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l9 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l7 + 4; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l7 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = C661::f661($l0, $l5, 1211404);
$l10 = $t13;
$t14 = $l10 + 4; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l11 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = $l10; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l10 = unpack('V', $__astroCompiler_M, $t15)[1];
do {
do {
$t16 = $l0 + 40; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l0 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = $l0; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = ((unpack('V', $__astroCompiler_M, $t17)[1]) !== 4294967295);
if ($t18) { break 1; }
$l0 = 1;
break 2;
} while (false);
$t19 = C10436::f10436($l0, $l5, 1211420);
$l0 = $t19;
$t20 = $l0 + 8; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l2 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = $l0 + 4; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l0 = unpack('V', $__astroCompiler_M, $t21)[1];
} while (false);
C10485::f10485(($l6 + 64) & 0xFFFFFFFF, $l1, ($l6 + 24) & 0xFFFFFFFF, $l7, $l9, $l10, $l11, $l3, $l4, $l0, $l2);
$t22 = $l6 + 64; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$t23 = ((unpack('V', $__astroCompiler_M, $t22)[1]) === 4294967295);
if ($t23) { break 2; }
$t24 = $l6 + 72; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$t25 = $l6 + 44; $t26 = unpack('V', $__astroCompiler_M, $t24)[1]; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l6 + 64; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
$t28 = $l6 + 36; $t29 = unpack('P', $__astroCompiler_M, $t27)[1]; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
__st64($__astroCompiler_M, $t28, $t29);
$t30 = $l6 + 60; $t31 = 0; if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255);
$t32 = $l6 + 56; $t33 = 0; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l6 + 48; $t35 = 17179869184; if ($t34 < 0 || $t34 + 8 > $__astroCompiler_N) __oob($t34);
__st64($__astroCompiler_M, $t34, $t35);
$l0 = ($l6 + 8) & 0xFFFFFFFF;
$t36 = $l0; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
$t37 = $l6 + 24; $t38 = unpack('P', $__astroCompiler_M, $t36)[1]; if ($t37 < 0 || $t37 + 8 > $__astroCompiler_N) __oob($t37);
__st64($__astroCompiler_M, $t37, $t38);
$t39 = $l0 + 8; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$t40 = $l6 + 32; $t41 = unpack('V', $__astroCompiler_M, $t39)[1]; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = C10505::f10505($l8, $l12, ($l6 + 24) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l6 + 80) & 0xFFFFFFFF;
return;
} while (false);
C11813::f11813(1212436, 43, ($l6 + 79) & 0xFFFFFFFF, 1212512, 1211436);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
