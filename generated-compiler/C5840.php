<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5840 {
public static function f5840($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l0 + 40; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$t1 = $l2 + 16; $t2 = unpack('P', $__astroCompiler_M, $t0)[1]; if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
__st64($__astroCompiler_M, $t1, $t2);
$t3 = $l2 + 28; $t4 = 10; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l2 + 24; $t6 = 1153344; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
do {
$t7 = C5684::f5684(($l2 + 16) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF);
$t8 = ($t7 === 0);
if ($t8) { break 1; }
$t9 = C5794::f5794($l1);
$t10 = (($t9 & 4) === 0);
if ($t10) { break 1; }
$t11 = $l1 + 108; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = C5770::f5770(($l1 + 120) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t11)[1]);
C5690::f5690(($l2 + 8) & 0xFFFFFFFF, ($l1 + 204) & 0xFFFFFFFF, $t12);
$t13 = $l2 + 12; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l3 = unpack('V', $__astroCompiler_M, $t13)[1];
do {
do {
do {
$t14 = $l2 + 8; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$l4 = ord($__astroCompiler_M[$t14]);
$t15 = ($l4 === 68);
if ($t15) { break 1; }
$t16 = ($l4 === 73);
if ($t16) { break 2; }
break 4;
} while (false);
$t17 = $l3 + 44; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = C5965::f5965(unpack('V', $__astroCompiler_M, $t17)[1]);
$t19 = $t18;
if ($t19) { break 3; }
break 2;
} while (false);
$t20 = $l3 + 12; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = C5965::f5965(unpack('V', $__astroCompiler_M, $t20)[1]);
$t22 = $t21;
if ($t22) { break 2; }
} while (false);
$t23 = $l0 + 4; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l3 = unpack('V', $__astroCompiler_M, $t23)[1];
$t24 = $l0; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l0 = unpack('V', $__astroCompiler_M, $t24)[1];
$t25 = C5313::f5313(1150278, 73);
$t26 = C6877::f6877($t25, $l0, $l3);
$t27 = C6882::f6882($t26, 1150351, 88);
C5648::f5648($l1, $t27);
} while (false);
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
