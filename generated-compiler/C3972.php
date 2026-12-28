<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3972 {
public static function f3972($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l3 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l4 = ord($__astroCompiler_M[$t0]);
do {
do {
do {
do {
do {
do {
do {
$t1 = $l2;
if ($t1) { break 1; }
$t2 = (($l4 & 255) === 132);
if ($t2) { break 2; }
C4047::f4047(($l3 + 8) & 0xFFFFFFFF, $l0);
$t3 = $l3 + 8; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = $l3 + 12; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
C1409::f1409(($l3 + 32) & 0xFFFFFFFF, ord($__astroCompiler_M[$t3]), unpack('V', $__astroCompiler_M, $t4)[1]);
C3552::f3552($l0, 132);
break 6;
} while (false);
$l2 = $l4 & 255;
$t5 = ($l2 === 107);
if ($t5) { break 2; }
$t6 = ($l2 === 132);
if ($t6) { break 3; }
C4047::f4047($l3, $l0);
$t7 = $l3; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$t8 = $l3 + 4; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
C1409::f1409(($l3 + 32) & 0xFFFFFFFF, ord($__astroCompiler_M[$t7]), unpack('V', $__astroCompiler_M, $t8)[1]);
C4004::f4004($l0, 132);
break 5;
} while (false);
C3552::f3552($l0, 132);
break 3;
} while (false);
C4629::f4629(($l3 + 16) & 0xFFFFFFFF, $l0, $l1);
$t9 = $l0 + 544; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = $l0 + 548; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = C2775::f2775(unpack('V', $__astroCompiler_M, $t9)[1], $l1, unpack('V', $__astroCompiler_M, $t10)[1], ($l3 + 16) & 0xFFFFFFFF);
$l0 = $t11;
break 4;
} while (false);
C4004::f4004($l0, 132);
} while (false);
$t12 = $l3 + 32; $t13 = 64; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255);
$t14 = $l3 + 36; $t15 = ($l1 + 1) & 0xFFFFFFFF; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l3 + 44; $t17 = 4294967295; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l0 + 548; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = $l3 + 40; $t20 = ((unpack('V', $__astroCompiler_M, $t18)[1]) + 4294967295) & 0xFFFFFFFF; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
} while (false);
$t21 = $l0 + 544; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = $l0 + 548; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$t23 = C2775::f2775(unpack('V', $__astroCompiler_M, $t21)[1], $l1, unpack('V', $__astroCompiler_M, $t22)[1], ($l3 + 32) & 0xFFFFFFFF);
$l0 = $t23;
} while (false);
$__astroCompiler_G0 = ($l3 + 48) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
