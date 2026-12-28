<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11574 {
public static function f11574($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
$t0 = $l2;
if ($t0) { break 1; }
$l4 = 0;
break 2;
} while (false);
$t1 = $l1; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l4 = (int)(((ord($__astroCompiler_M[$t1])) === 47));
} while (false);
$t2 = $l3 + 62; $t3 = $l4; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255);
$t4 = $l3 + 36; $t5 = $l2; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l3 + 32; $t7 = $l1; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l3 + 60; $t9 = 513; if ($t8 < 0 || $t8 + 2 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255);
$t10 = $l3 + 40; $t11 = 255; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255);
C11564::f11564(($l3 + 4) & 0xFFFFFFFF, ($l3 + 32) & 0xFFFFFFFF);
do {
do {
do {
$t12 = $l3 + 4; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$l2 = ord($__astroCompiler_M[$t12]);
$t13 = ($l2 === 255);
if ($t13) { break 1; }
$t14 = ($l2 === 9);
if ($t14) { break 2; }
} while (false);
$l2 = 0;
break 2;
} while (false);
$t15 = $l3 + 8; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l5 = unpack('V', $__astroCompiler_M, $t15)[1];
do {
do {
do {
do {
do {
do {
$t16 = $l3 + 12; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l1 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = $l1;
if ($t17 === 0) { break 3; } elseif ($t17 === 1) { break 2; } elseif ($t17 === 2) { break 1; } else { break 2; }
} while (false);
do {
$t18 = $l5; if ($t18 < 0 || $t18 + 2 > $__astroCompiler_N) __oob($t18);
$t19 = (((ord($__astroCompiler_M[$t18]) | (ord($__astroCompiler_M[$t18 + 1]) << 8))) !== 11822);
if ($t19) { break 1; }
$l6 = 2;
$l4 = 0;
break 5;
} while (false);
$t20 = ($l1 === 0);
if ($t20) { break 2; }
} while (false);
$l6 = ($l5 + $l1) & 0xFFFFFFFF;
$l2 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l4 = ($l6 + $l2) & 0xFFFFFFFF;
$t21 = (($l4 + 4294967295) & 0xFFFFFFFF); if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$t22 = ((ord($__astroCompiler_M[$t21])) === 46);
if ($t22) { break 3; }
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$t23 = ($l1 + $l2) & 0xFFFFFFFF;
if ($t23) { continue 1; }
break;
}
} while (false);
$l2 = 0;
$l4 = $l5;
break 3;
} while (false);
do {
$l6 = ((($l1 + $l2) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$t24 = ($l6 === 0);
if ($t24) { break 1; }
$l1 = ((($l1 - $l1) & 0xFFFFFFFF) - $l2) & 0xFFFFFFFF;
break 2;
} while (false);
$l4 = 0;
$l6 = $l1;
} while (false);
$l2 = $l5;
} while (false);
$l1 = ($l2) ? $l6 : $l1;
$l2 = ($l2) ? $l2 : $l4;
} while (false);
$t25 = $l0 + 4; $t26 = $l1; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l0; $t28 = $l2; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$__astroCompiler_G0 = ($l3 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
