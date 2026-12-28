<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4589 {
public static function f4589($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
C3604::f3604($l1);
do {
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
$l4 = ((unpack('P', $__astroCompiler_M, $t1)[1]) & 0xFFFFFFFF);
$l5 = $l4 & 255;
$t2 = ($l5 === 130);
if ($t2) { break 1; }
$t3 = $l1 + 288; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$l6 = unpack('P', $__astroCompiler_M, $t3)[1];
do {
$t4 = ($l5 === 166);
if ($t4) { break 1; }
$t5 = (((($l4 + 107) & 0xFFFFFFFF) & 255) < 12);
if ($t5) { break 1; }
$t6 = (((($l4 + 4294967292) & 0xFFFFFFFF) & 255) < 88);
if ($t6) { break 1; }
C3519::f3519(($l2 + 16) & 0xFFFFFFFF, $l1);
$t7 = $l2 + 20; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l1 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l2 + 16; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$l5 = ord($__astroCompiler_M[$t8]);
break 3;
} while (false);
$t9 = $l1 + 304; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l5 = ($l6 & 0xFFFFFFFF);
$t10 = $l2 + 24; $t11 = ((unpack('V', $__astroCompiler_M, $t9)[1]) + $l5) & 0xFFFFFFFF; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l2 + 28; $t13 = ((((__shru64($l6, 32)) & 0xFFFFFFFF)) - $l5) & 0xFFFFFFFF; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
do {
$t14 = C3936::f3936(($l2 + 24) & 0xFFFFFFFF, 1117684);
$t15 = $t14;
if ($t15) { break 1; }
$l5 = 32;
$t16 = C3978::f3978($l1, $l3, 0);
$l1 = $t16;
break 3;
} while (false);
C4621::f4621(($l2 + 8) & 0xFFFFFFFF, $l1, $l3, 0);
$l5 = 32;
$t17 = $l2 + 12; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l1 = unpack('V', $__astroCompiler_M, $t17)[1];
break 2;
} while (false);
$l5 = 33;
$t18 = C3974::f3974($l1, $l3, 0);
$l1 = $t18;
} while (false);
$t19 = $l0; $t20 = $l5; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255);
$t21 = $l0 + 4; $t22 = $l1; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
