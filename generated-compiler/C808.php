<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C808 {
public static function f808($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__astroCompiler_G0 - 112) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l3 + 108; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3 + 100; $t3 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l3 + 96; $t5 = $l2; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l3 + 92; $t7 = $l1; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l3 + 84; $t9 = 55834574858; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
__st64($__astroCompiler_M, $t8, $t9);
$t10 = $l3 + 76; $t11 = 146028888156; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
__st64($__astroCompiler_M, $t10, $t11);
$t12 = $l3 + 104; $t13 = ($l1 + $l2) & 0xFFFFFFFF; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$l4 = ($l3 + 100) & 0xFFFFFFFF;
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C85::f85(($l3 + 32) & 0xFFFFFFFF, $l4);
$t14 = $l3 + 36; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l5 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = ($l5 === 4294967295);
if ($t15) { break 2; }
$t16 = $l3 + 64; $t17 = $l5; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = C971::f971(($l3 + 64) & 0xFFFFFFFF, ($l3 + 76) & 0xFFFFFFFF, 4);
$t19 = ($t18 === 0);
if ($t19) { continue 1; }
break;
}
C3915::f3915(($l3 + 40) & 0xFFFFFFFF, $l1, $l2, 92, 1093490, 2);
C3367::f3367(($l3 + 24) & 0xFFFFFFFF, ($l3 + 40) & 0xFFFFFFFF);
$t20 = $l3 + 24; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = $l3 + 28; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
C3915::f3915(($l3 + 52) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t20)[1], unpack('V', $__astroCompiler_M, $t21)[1], 34, 1093492, 2);
C3367::f3367(($l3 + 16) & 0xFFFFFFFF, ($l3 + 52) & 0xFFFFFFFF);
$t22 = $l3 + 16; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$t23 = $l3 + 20; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
C3915::f3915(($l3 + 64) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t22)[1], unpack('V', $__astroCompiler_M, $t23)[1], 10, 1093494, 2);
C3367::f3367(($l3 + 8) & 0xFFFFFFFF, ($l3 + 64) & 0xFFFFFFFF);
$t24 = $l3 + 8; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$t25 = $l3 + 12; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
C3915::f3915(($l3 + 76) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t24)[1], unpack('V', $__astroCompiler_M, $t25)[1], 13, 1093496, 2);
C7194::f7194($l0, ($l3 + 76) & 0xFFFFFFFF);
C140::f140(($l3 + 64) & 0xFFFFFFFF);
C140::f140(($l3 + 52) & 0xFFFFFFFF);
C140::f140(($l3 + 40) & 0xFFFFFFFF);
break 2;
} while (false);
$t26 = $l0 + 8; $t27 = $l2; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l0 + 4; $t29 = $l1; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l0; $t31 = 4294967295; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l3 + 112) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
