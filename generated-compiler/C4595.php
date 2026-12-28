<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4595 {
public static function f4595($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l3 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) === 132);
if ($t1) { break 1; }
C4047::f4047(($l3 + 8) & 0xFFFFFFFF, $l0);
$t2 = $l3 + 8; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = $l3 + 12; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C1409::f1409(($l3 + 16) & 0xFFFFFFFF, ord($__astroCompiler_M[$t2]), unpack('V', $__astroCompiler_M, $t3)[1]);
do {
$t4 = $l2;
if ($t4) { break 1; }
C3552::f3552($l0, 132);
break 3;
} while (false);
C4004::f4004($l0, 132);
break 2;
} while (false);
do {
do {
$t5 = $l2;
if ($t5) { break 1; }
C3552::f3552($l0, 132);
$t6 = $l0 + 548; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l2 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = C4597::f4597($l1, $l2);
C3573::f3573(($l0 + 320) & 0xFFFFFFFF, $t7);
break 2;
} while (false);
C4004::f4004($l0, 132);
$t8 = $l0 + 548; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l2 = unpack('V', $__astroCompiler_M, $t8)[1];
} while (false);
$t9 = $l3 + 16; $t10 = 64; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255);
$t11 = $l3 + 20; $t12 = ($l1 + 1) & 0xFFFFFFFF; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l3 + 28; $t14 = 4294967295; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l3 + 24; $t16 = ($l2 + 4294967295) & 0xFFFFFFFF; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
} while (false);
$t17 = $l0 + 544; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = $l0 + 548; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = C2775::f2775(unpack('V', $__astroCompiler_M, $t17)[1], $l1, unpack('V', $__astroCompiler_M, $t18)[1], ($l3 + 16) & 0xFFFFFFFF);
$l0 = $t19;
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
