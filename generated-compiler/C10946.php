<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10946 {
public static function f10946($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C7457::f7457(($l2 + 12) & 0xFFFFFFFF, $l1);
$t0 = $l2 + 16; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l3 = ord($__astroCompiler_M[$t0]);
do {
do {
$t1 = $l2 + 12; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = ($l4 === 4294967294);
if ($t2) { break 1; }
$t3 = $l2 + 40; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$t4 = $l0 + 28; $t5 = unpack('P', $__astroCompiler_M, $t3)[1]; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
__st64($__astroCompiler_M, $t4, $t5);
$t6 = $l2 + 33; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
$t7 = $l0 + 21; $t8 = unpack('P', $__astroCompiler_M, $t6)[1]; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
__st64($__astroCompiler_M, $t7, $t8);
$t9 = $l2 + 25; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
$t10 = $l0 + 13; $t11 = unpack('P', $__astroCompiler_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
__st64($__astroCompiler_M, $t10, $t11);
$t12 = $l2 + 17; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
$t13 = $l0 + 5; $t14 = unpack('P', $__astroCompiler_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
__st64($__astroCompiler_M, $t13, $t14);
$t15 = $l0 + 4; $t16 = $l3; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255);
$t17 = $l0; $t18 = $l4; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
break 2;
} while (false);
C9070::f9070(($l2 + 12) & 0xFFFFFFFF, $l1);
do {
do {
$t19 = $l2 + 12; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$t20 = ((unpack('V', $__astroCompiler_M, $t19)[1]) === 4294967294);
if ($t20) { break 1; }
C7408::f7408(($l2 + 12) & 0xFFFFFFFF);
$l1 = $l3;
break 2;
} while (false);
$t21 = $l2 + 16; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$l1 = ord($__astroCompiler_M[$t21]);
} while (false);
$t22 = $l0 + 5; $t23 = $l1; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255);
$t24 = $l0 + 4; $t25 = $l3; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255);
$t26 = $l0; $t27 = 4294967294; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l2 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
