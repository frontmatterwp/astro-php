<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4140 {
public static function f4140($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l3 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
do {
do {
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l5 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = (($l5 & 255) !== 166);
if ($t2) { break 1; }
$t3 = $l1 + 553; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = (ord($__astroCompiler_M[$t3])) & 1;
if ($t4) { break 2; }
} while (false);
$t5 = $l1 + 206; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$l6 = ord($__astroCompiler_M[$t5]);
C4093::f4093(($l3 + 16) & 0xFFFFFFFF, $l1, $l4);
$t6 = $l3 + 20; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l7 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l3 + 28; $t8 = $l7; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l3 + 16; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$l8 = ord($__astroCompiler_M[$t9]);
$t10 = $l3 + 24; $t11 = $l8; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255);
$t12 = ($l6 === 0);
if ($t12) { break 2; }
C4104::f4104(($l3 + 24) & 0xFFFFFFFF);
$t13 = $l3 + 28; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l7 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = $l3 + 24; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$l8 = ord($__astroCompiler_M[$t14]);
break 2;
} while (false);
C4139::f4139(($l3 + 8) & 0xFFFFFFFF, $l1, $l4, $l2);
$t15 = $l3 + 12; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l7 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = $l3 + 8; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$l8 = ord($__astroCompiler_M[$t16]);
} while (false);
C4144::f4144($l3, $l1, $l4, $l8, $l7, (int)((($l5 & 255) === 110)), $l2);
$t17 = $l3; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$l1 = ord($__astroCompiler_M[$t17]);
$t18 = $l3 + 4; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = $l0 + 4; $t20 = unpack('V', $__astroCompiler_M, $t18)[1]; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l0; $t22 = $l1; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255);
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
