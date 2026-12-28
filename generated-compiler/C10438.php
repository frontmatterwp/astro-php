<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10438 {
public static function f10438($l0, $l1, $l2, $l3) {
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
$l4 = ($__astroCompiler_G0 - 96) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$t0 = C10504::f10504(($l0 + 24) & 0xFFFFFFFF, $l3, 1213836);
$l5 = $t0;
C7346::f7346(($l4 + 40) & 0xFFFFFFFF, $l1, $l2);
C10503::f10503(($l4 + 16) & 0xFFFFFFFF, $l5, ($l4 + 40) & 0xFFFFFFFF);
do {
do {
$t1 = $l4 + 24; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = ((unpack('V', $__astroCompiler_M, $t1)[1]) === 4294967295);
if ($t2) { break 1; }
$t3 = $l0 + 36; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l5 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l4 + 36; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l6 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l4 + 16; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
$l11 = unpack('P', $__astroCompiler_M, $t5)[1];
C7346::f7346(($l4 + 40) & 0xFFFFFFFF, 1204977, 2);
$t6 = C10436::f10436(($l0 + 12) & 0xFFFFFFFF, $l3, 1211292);
$l7 = $t6;
$t7 = $l7 + 8; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l8 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l7 + 4; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l7 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = C661::f661($l0, $l3, 1211308);
$l9 = $t9;
$t10 = $l9 + 4; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l10 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = $l9; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l9 = unpack('V', $__astroCompiler_M, $t11)[1];
C9686::f9686(($l4 + 8) & 0xFFFFFFFF, $l1, $l2, 2, 1211324);
$t12 = $l4 + 12; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l2 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = $l4 + 8; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l1 = unpack('V', $__astroCompiler_M, $t13)[1];
do {
do {
$t14 = $l0 + 40; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l0 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = $l0; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = ((unpack('V', $__astroCompiler_M, $t15)[1]) !== 4294967295);
if ($t16) { break 1; }
$l0 = 1;
$l3 = 0;
break 2;
} while (false);
$t17 = C10436::f10436($l0, $l3, 1211340);
$l0 = $t17;
$t18 = $l0 + 8; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l3 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = $l0 + 4; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l0 = unpack('V', $__astroCompiler_M, $t19)[1];
} while (false);
C10485::f10485(($l4 + 80) & 0xFFFFFFFF, $l5, ($l4 + 40) & 0xFFFFFFFF, $l7, $l8, $l9, $l10, $l1, $l2, $l0, $l3);
$t20 = $l4 + 80; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = ((unpack('V', $__astroCompiler_M, $t20)[1]) === 4294967295);
if ($t21) { break 2; }
$t22 = $l4 + 88; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$t23 = $l4 + 60; $t24 = unpack('V', $__astroCompiler_M, $t22)[1]; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l4 + 80; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
$t26 = $l4 + 52; $t27 = unpack('P', $__astroCompiler_M, $t25)[1]; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
__st64($__astroCompiler_M, $t26, $t27);
$t28 = $l4 + 76; $t29 = 0; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255);
$t30 = $l4 + 72; $t31 = 0; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l4 + 64; $t33 = 17179869184; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
__st64($__astroCompiler_M, $t32, $t33);
$l0 = ($l4 + 24) & 0xFFFFFFFF;
$t34 = $l0; if ($t34 < 0 || $t34 + 8 > $__astroCompiler_N) __oob($t34);
$t35 = $l4 + 40; $t36 = unpack('P', $__astroCompiler_M, $t34)[1]; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
__st64($__astroCompiler_M, $t35, $t36);
$t37 = $l0 + 8; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$t38 = $l4 + 48; $t39 = unpack('V', $__astroCompiler_M, $t37)[1]; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = C10505::f10505($l6, $l11, ($l4 + 40) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l4 + 96) & 0xFFFFFFFF;
return;
} while (false);
C11813::f11813(1212436, 43, ($l4 + 95) & 0xFFFFFFFF, 1212512, 1211356);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
