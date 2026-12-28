<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4249 {
public static function f4249($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l3 = ord($__astroCompiler_M[$t0]);
$t1 = ($l3 !== 160);
if ($t1) { break 1; }
C4115::f4115(($l2 + 8) & 0xFFFFFFFF, $l1);
$l3 = 0;
$t2 = $l2 + 8; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l4 = ord($__astroCompiler_M[$t2]);
$t3 = $l2 + 12; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l1 = unpack('V', $__astroCompiler_M, $t3)[1];
break 2;
} while (false);
do {
$t4 = (((($l3 + 107) & 0xFFFFFFFF) & 255) < 11);
if ($t4) { break 1; }
do {
do {
$t5 = ($l3 === 108);
if ($t5) { break 1; }
$t6 = ($l3 === 166);
if ($t6) { break 2; }
C4082::f4082(($l2 + 56) & 0xFFFFFFFF, $l1);
$t7 = C3678::f3678($l1, ($l2 + 56) & 0xFFFFFFFF);
$l1 = $t7;
$l3 = 0;
$l4 = 64;
break 4;
} while (false);
C4316::f4316(($l2 + 24) & 0xFFFFFFFF, $l1);
$l3 = 1;
$t8 = $l2 + 24; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$l4 = ord($__astroCompiler_M[$t8]);
$t9 = $l2 + 28; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l1 = unpack('V', $__astroCompiler_M, $t9)[1];
break 3;
} while (false);
C4127::f4127(($l2 + 32) & 0xFFFFFFFF, $l1);
$t10 = $l2 + 40; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = $l2 + 44; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = $l2 + 32; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = $l2 + 36; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = C4317::f4317(unpack('V', $__astroCompiler_M, $t10)[1], unpack('V', $__astroCompiler_M, $t11)[1], unpack('V', $__astroCompiler_M, $t12)[1], unpack('V', $__astroCompiler_M, $t13)[1]);
C3573::f3573(($l1 + 320) & 0xFFFFFFFF, $t14);
$l3 = 0;
$l4 = 65;
$t15 = C3678::f3678($l1, ($l2 + 32) & 0xFFFFFFFF);
$l1 = $t15;
break 2;
} while (false);
C4115::f4115(($l2 + 16) & 0xFFFFFFFF, $l1);
$l3 = 0;
$t16 = $l2 + 16; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$l4 = ord($__astroCompiler_M[$t16]);
$t17 = $l2 + 20; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l1 = unpack('V', $__astroCompiler_M, $t17)[1];
} while (false);
$t18 = $l0 + 8; $t19 = $l3; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255);
$t20 = $l0 + 4; $t21 = $l1; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l0; $t23 = $l4; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255);
$__astroCompiler_G0 = ($l2 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
