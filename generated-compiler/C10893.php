<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10893 {
public static function f10893($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$l4 = $l1;
$l5 = $l2;
do {
$t0 = ($l2 !== 4294967295);
if ($t0) { break 1; }
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l5 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l4 = unpack('V', $__astroCompiler_M, $t2)[1];
} while (false);
$l6 = 8;
do {
do {
do {
$t3 = C10875::f10875($l4, $l5, 1206403, 8);
$t4 = ($t3 === 0);
if ($t4) { break 1; }
$l7 = 2;
break 2;
} while (false);
$l6 = 5;
do {
$t5 = C10875::f10875($l4, $l5, 1206411, 5);
$t6 = ($t5 === 0);
if ($t6) { break 1; }
$l7 = 4;
break 2;
} while (false);
$l6 = 3;
do {
$t7 = C10875::f10875($l4, $l5, 1206420, 3);
$t8 = ($t7 === 0);
if ($t8) { break 1; }
$l7 = 16;
break 2;
} while (false);
$l7 = 1;
$l6 = 4;
$t9 = C10875::f10875($l4, $l5, 1206416, 4);
$t10 = ($t9 === 0);
if ($t10) { break 2; }
$l7 = 8;
} while (false);
C9686::f9686($l3, $l4, $l5, $l6, 1203956);
$t11 = $l3 + 4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l5 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l3; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l4 = unpack('V', $__astroCompiler_M, $t12)[1];
} while (false);
C10547::f10547(($l3 + 12) & 0xFFFFFFFF, $l4, $l5, $l7);
$t13 = $l3 + 28; $t14 = $l2; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l3 + 24; $t16 = $l1; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
do {
do {
$t17 = $l3 + 12; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = ((unpack('V', $__astroCompiler_M, $t17)[1]) !== 4294967295);
if ($t18) { break 1; }
C10978::f10978($l0, $l1, $l2);
break 2;
} while (false);
$t19 = $l3 + 20; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$t20 = $l0 + 8; $t21 = unpack('V', $__astroCompiler_M, $t19)[1]; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l3 + 12; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
$t23 = $l0; $t24 = unpack('P', $__astroCompiler_M, $t22)[1]; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
__st64($__astroCompiler_M, $t23, $t24);
C7468::f7468(($l3 + 24) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
