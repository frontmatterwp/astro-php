<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4998 {
public static function f4998($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
$t0 = $l1 + 217; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 1);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ((ord($__astroCompiler_M[$t2])) !== 64);
if ($t3) { break 1; }
$t4 = $l0 + 12; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l4 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = C6192::f6192(($l0 + 16) & 0xFFFFFFFF);
C4689::f4689($l3, $t5, $l1);
$t6 = $l3; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l5 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = ($l5 === 0);
if ($t7) { break 2; }
$t8 = $l3 + 4; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l6 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l3 + 16; $t10 = $l5; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l3 + 20; $t12 = $l6; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l4 + 8; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
$t14 = $l3 + 24; $t15 = unpack('P', $__astroCompiler_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
__st64($__astroCompiler_M, $t14, $t15);
$t16 = C4875::f4875(($l3 + 24) & 0xFFFFFFFF, ($l3 + 16) & 0xFFFFFFFF);
$t17 = $t16;
if ($t17) { break 3; }
break 2;
} while (false);
$t18 = C6192::f6192(($l0 + 16) & 0xFFFFFFFF);
C4689::f4689(($l3 + 8) & 0xFFFFFFFF, $t18, $l1);
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t19 = $l0 + 8; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$l4 = ord($__astroCompiler_M[$t19]);
$t20 = ($l4 + 4294967232) & 0xFFFFFFFF;
if ($t20 === 0) { break 3; } elseif ($t20 === 1) { break 2; } else { break 1; }
} while (false);
$t21 = ($l4 === 5);
if ($t21) { break 3; }
$l4 = ($l0 + 8) & 0xFFFFFFFF;
$t22 = $l0 + 28; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$t23 = ord($__astroCompiler_M[$t22]);
if ($t23) { break 4; }
break 7;
} while (false);
$t24 = $l0 + 12; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
C4777::f4777(unpack('V', $__astroCompiler_M, $t24)[1], $l1, $l1);
break 7;
} while (false);
$t25 = $l0 + 12; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
C4808::f4808(unpack('V', $__astroCompiler_M, $t25)[1], $l1, $l1);
break 6;
} while (false);
$t26 = $l0 + 28; if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
$t27 = ord($__astroCompiler_M[$t26]);
if ($t27) { break 2; }
break 3;
} while (false);
C4747::f4747(($l1 + 160) & 0xFFFFFFFF, 91);
break 3;
} while (false);
C4747::f4747(($l1 + 160) & 0xFFFFFFFF, 91);
} while (false);
$t28 = $l0 + 12; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
C4887::f4887($l1, unpack('V', $__astroCompiler_M, $t28)[1], 0);
$t29 = $l0 + 28; if ($t29 < 0 || $t29 + 1 > $__astroCompiler_N) __oob($t29);
$t30 = ((ord($__astroCompiler_M[$t29])) === 0);
if ($t30) { break 2; }
C4747::f4747(($l1 + 160) & 0xFFFFFFFF, 93);
break 2;
} while (false);
$t31 = C4888::f4888($l4);
C4759::f4759($t31, $l1, 1, 0);
$t32 = $l0 + 28; if ($t32 < 0 || $t32 + 1 > $__astroCompiler_N) __oob($t32);
$t33 = ((ord($__astroCompiler_M[$t32])) === 0);
if ($t33) { break 1; }
C4747::f4747(($l1 + 160) & 0xFFFFFFFF, 93);
} while (false);
C4756::f4756($l1);
C4748::f4748($l1);
} while (false);
C4995::f4995(($l0 + 16) & 0xFFFFFFFF, $l1, $l2);
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
