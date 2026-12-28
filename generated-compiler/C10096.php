<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10096 {
public static function f10096($l0, $l1, $l2, $l3) {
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
$l4 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$t0 = C10504::f10504(($l0 + 24) & 0xFFFFFFFF, $l3, 1214220);
$l5 = $t0;
C7346::f7346(($l4 + 32) & 0xFFFFFFFF, $l1, $l2);
C10503::f10503(($l4 + 8) & 0xFFFFFFFF, $l5, ($l4 + 32) & 0xFFFFFFFF);
do {
do {
do {
do {
$t1 = $l4 + 16; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = ((unpack('V', $__astroCompiler_M, $t1)[1]) === 4294967295);
if ($t2) { break 1; }
$t3 = $l0 + 36; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l6 = unpack('V', $__astroCompiler_M, $t3)[1];
$l5 = 0;
$t4 = $l4 + 40; $t5 = 0; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l4 + 32; $t7 = 4294967296; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
__st64($__astroCompiler_M, $t6, $t7);
$t8 = C10436::f10436(($l0 + 12) & 0xFFFFFFFF, $l3, 1214236);
$l7 = $t8;
$t9 = $l7 + 8; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l8 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l7 + 4; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l7 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = C661::f661($l0, $l3, 1214252);
$l9 = $t11;
$t12 = $l9 + 4; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l10 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = $l9; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l9 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = $l0 + 40; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l0 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = $l0; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = ((unpack('V', $__astroCompiler_M, $t15)[1]) !== 4294967295);
if ($t16) { break 2; }
$l0 = 1;
break 3;
} while (false);
$t17 = $l4 + 8; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = (((unpack('V', $__astroCompiler_M, $t17)[1]) + 4294967292) & 0xFFFFFFFF); $t19 = 1; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255);
break 3;
} while (false);
$t20 = C10436::f10436($l0, $l3, 1214268);
$l0 = $t20;
$t21 = $l0 + 8; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l5 = unpack('V', $__astroCompiler_M, $t21)[1];
$t22 = $l0 + 4; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l0 = unpack('V', $__astroCompiler_M, $t22)[1];
} while (false);
C10485::f10485(($l4 + 64) & 0xFFFFFFFF, $l6, ($l4 + 32) & 0xFFFFFFFF, $l7, $l8, $l9, $l10, $l1, $l2, $l0, $l5);
do {
$t23 = $l4 + 64; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = ((unpack('V', $__astroCompiler_M, $t23)[1]) !== 4294967295);
if ($t24) { break 1; }
C11813::f11813(1212436, 43, ($l4 + 79) & 0xFFFFFFFF, 1212512, 1214284);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t25 = $l4 + 72; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$t26 = $l4 + 40; $t27 = unpack('V', $__astroCompiler_M, $t25)[1]; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l4 + 64; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
$t29 = $l4 + 32; $t30 = unpack('P', $__astroCompiler_M, $t28)[1]; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
__st64($__astroCompiler_M, $t29, $t30);
$t31 = $l4 + 56; $t32 = 1; if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255);
$t33 = $l4 + 52; $t34 = 0; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l4 + 44; $t36 = 17179869184; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
__st64($__astroCompiler_M, $t35, $t36);
$t37 = C10512::f10512(($l4 + 8) & 0xFFFFFFFF, ($l4 + 32) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l4 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
