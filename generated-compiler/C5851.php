<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5851 {
public static function f5851($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l2 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C5931::f5931(($l2 + 8) & 0xFFFFFFFF, ($l0 + 16) & 0xFFFFFFFF);
$t0 = $l2 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l2 + 12; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = ($l3 + (__mul32((unpack('V', $__astroCompiler_M, $t1)[1]), 36))) & 0xFFFFFFFF;
$l5 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l6 = $l7;
$l8 = $l0;
$l0 = ($l3 + 4294967260) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l7 = ($l0 + 36) & 0xFFFFFFFF;
$t2 = ($l7 === $l4);
if ($t2) { break 3; }
$l3 = ($l0 + 44) & 0xFFFFFFFF;
$l0 = $l7;
$t3 = $l3; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ((ord($__astroCompiler_M[$t3])) !== 255);
if ($t4) { continue 1; }
break;
}
$l3 = ($l7 + 36) & 0xFFFFFFFF;
$l9 = $l5 & 1;
$t5 = (($l7 + 4) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l0 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l7; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l7 = unpack('V', $__astroCompiler_M, $t6)[1];
$l5 = 1;
$t7 = ($l9 === 0);
if ($t7) { continue 1; }
break;
}
$t8 = C5396::f5396(1152545, 4, 1152549, 72);
$l4 = $t8;
$t9 = C5307::f5307(48);
$l3 = $t9;
C5247::f5247(($l2 + 32) & 0xFFFFFFFF, $l6, $l8, 1152621, 31);
C5247::f5247(($l2 + 56) & 0xFFFFFFFF, $l7, $l0, 1152652, 44);
$t10 = $l2 + 48; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
$t11 = $l3 + 16; $t12 = unpack('P', $__astroCompiler_M, $t10)[1]; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
__st64($__astroCompiler_M, $t11, $t12);
$t13 = $l2 + 40; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
$t14 = $l3 + 8; $t15 = unpack('P', $__astroCompiler_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
__st64($__astroCompiler_M, $t14, $t15);
$t16 = $l2 + 32; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
$t17 = $l3; $t18 = unpack('P', $__astroCompiler_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
__st64($__astroCompiler_M, $t17, $t18);
$t19 = $l2 + 56; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
$t20 = $l3 + 24; $t21 = unpack('P', $__astroCompiler_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
__st64($__astroCompiler_M, $t20, $t21);
$t22 = $l2 + 64; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
$t23 = $l3 + 32; $t24 = unpack('P', $__astroCompiler_M, $t22)[1]; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
__st64($__astroCompiler_M, $t23, $t24);
$t25 = $l2 + 72; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
$t26 = $l3 + 40; $t27 = unpack('P', $__astroCompiler_M, $t25)[1]; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
__st64($__astroCompiler_M, $t26, $t27);
$t28 = $l2 + 28; $t29 = 2; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l2 + 24; $t31 = $l3; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l2 + 20; $t33 = 2; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = C5310::f5310($l4, ($l2 + 20) & 0xFFFFFFFF);
C5648::f5648($l1, $t34);
} while (false);
$__astroCompiler_G0 = ($l2 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
