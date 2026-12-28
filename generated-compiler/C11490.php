<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11490 {
public static function f11490($l0, $l1) {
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
$l10 = 0;
$l11 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$l3 = 0;
do {
do {
$t0 = $l1 + 49; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1) { break 1; }
$l4 = ($l1 + 28) & 0xFFFFFFFF;
$t2 = $l1 + 28; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l5 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l1 + 32; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l6 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l1 + 20; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l7 = unpack('V', $__astroCompiler_M, $t4)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l8 = $l6;
$l9 = $l5;
C11459::f11459($l2, $l4);
$t5 = $l2 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l10 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = ($l10 === 4294967295);
if ($t6) { break 2; }
$t7 = $l2; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l11 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l1 + 28; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l5 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l1 + 32; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l6 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l2 + 12; $t11 = $l10; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = C971::f971(($l2 + 12) & 0xFFFFFFFF, $l1, 5);
$t13 = ($t12 === 0);
if ($t13) { continue 1; }
break;
}
$t14 = $l1 + 40; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l10 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = $l1 + 40; $t16 = ((((($l11 + $l8) & 0xFFFFFFFF) - (($l9 + $l6) & 0xFFFFFFFF)) & 0xFFFFFFFF) + $l5) & 0xFFFFFFFF; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$l3 = ($l7 + $l10) & 0xFFFFFFFF;
$l5 = ($l11 - $l10) & 0xFFFFFFFF;
break 3;
} while (false);
$t17 = $l1 + 49; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$t18 = ord($__astroCompiler_M[$t17]);
if ($t18) { break 1; }
$t19 = $l1 + 49; $t20 = 1; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255);
do {
do {
$t21 = $l1 + 48; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$t22 = ((ord($__astroCompiler_M[$t21])) !== 1);
if ($t22) { break 1; }
$t23 = $l1 + 44; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l10 = unpack('V', $__astroCompiler_M, $t23)[1];
$t24 = $l1 + 40; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l6 = unpack('V', $__astroCompiler_M, $t24)[1];
break 2;
} while (false);
$t25 = $l1 + 44; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l10 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = $l1 + 40; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l6 = unpack('V', $__astroCompiler_M, $t26)[1];
$t27 = ($l10 === $l6);
if ($t27) { break 3; }
} while (false);
$l5 = ($l10 - $l6) & 0xFFFFFFFF;
$t28 = $l1 + 20; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l3 = ((unpack('V', $__astroCompiler_M, $t28)[1]) + $l6) & 0xFFFFFFFF;
break 2;
} while (false);
} while (false);
$t29 = $l0 + 4; $t30 = $l5; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l0; $t32 = $l3; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
