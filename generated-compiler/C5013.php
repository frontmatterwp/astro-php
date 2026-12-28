<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5013 {
public static function f5013($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 64);
if ($t1) { break 1; }
do {
do {
$t2 = $l0 + 16; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ord($__astroCompiler_M[$t2]);
if ($t3 === 0) { break 1; } elseif ($t3 === 1) { break 3; } elseif ($t3 === 2) { break 3; } elseif ($t3 === 3) { break 2; } else { break 3; }
} while (false);
$t4 = $l0 + 12; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l4 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l0 + 20; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
C4876::f4876(($l3 + 8) & 0xFFFFFFFF, $l1, unpack('V', $__astroCompiler_M, $t5)[1]);
$t6 = $l3 + 8; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
$t7 = $l3 + 24; $t8 = unpack('P', $__astroCompiler_M, $t6)[1]; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
__st64($__astroCompiler_M, $t7, $t8);
$t9 = C4916::f4916(($l4 + 8) & 0xFFFFFFFF, ($l3 + 24) & 0xFFFFFFFF);
$t10 = $t9;
if ($t10) { break 3; }
break 2;
} while (false);
$t11 = $l0 + 20; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l4 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l4 + 8; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$t13 = ord($__astroCompiler_M[$t12]);
if ($t13) { break 1; }
$t14 = $l0 + 12; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l5 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = $l4 + 12; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
C4876::f4876(($l3 + 16) & 0xFFFFFFFF, $l1, unpack('V', $__astroCompiler_M, $t15)[1]);
$t16 = $l3 + 16; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
$t17 = $l3 + 24; $t18 = unpack('P', $__astroCompiler_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
__st64($__astroCompiler_M, $t17, $t18);
$t19 = C4916::f4916(($l5 + 8) & 0xFFFFFFFF, ($l3 + 24) & 0xFFFFFFFF);
$t20 = $t19;
if ($t20) { break 2; }
} while (false);
$l4 = ($l0 + 8) & 0xFFFFFFFF;
do {
$t21 = $l0 + 29; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$t22 = ((ord($__astroCompiler_M[$t21])) === 0);
if ($t22) { break 1; }
C4747::f4747(($l1 + 160) & 0xFFFFFFFF, 91);
} while (false);
C4917::f4917($l4, $l1, $l2);
do {
$t23 = $l0 + 29; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$t24 = ((ord($__astroCompiler_M[$t23])) === 0);
if ($t24) { break 1; }
C4747::f4747(($l1 + 160) & 0xFFFFFFFF, 93);
} while (false);
C4756::f4756($l1);
C4748::f4748($l1);
} while (false);
C5009::f5009(($l0 + 16) & 0xFFFFFFFF, $l1, $l2);
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
