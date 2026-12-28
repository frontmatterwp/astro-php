<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5017 {
public static function f5017($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
do {
$t0 = $l0 + 26; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) === 0);
if ($t1) { break 1; }
C5201::f5201(($l1 + 160) & 0xFFFFFFFF, 1141675, 9);
} while (false);
do {
do {
do {
do {
do {
do {
$t2 = $l0 + 24; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ord($__astroCompiler_M[$t2]);
if ($t3) { break 1; }
$t4 = $l0 + 8; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$l3 = ord($__astroCompiler_M[$t4]);
$t5 = ($l3 + 4294967232) & 0xFFFFFFFF;
if ($t5 === 0) { break 3; } elseif ($t5 === 1) { break 4; } else { break 2; }
} while (false);
$l3 = ($l1 + 160) & 0xFFFFFFFF;
C4747::f4747($l3, 91);
C4917::f4917(($l0 + 8) & 0xFFFFFFFF, $l1, $l2);
C4747::f4747($l3, 93);
break 5;
} while (false);
$t6 = ($l3 === 5);
if ($t6) { break 3; }
$t7 = C4888::f4888(($l0 + 8) & 0xFFFFFFFF);
C4759::f4759($t7, $l1, 1, $l2);
break 4;
} while (false);
$t8 = $l0 + 12; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
C4808::f4808(unpack('V', $__astroCompiler_M, $t8)[1], $l1, $l0);
break 3;
} while (false);
$t9 = $l0 + 12; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l3 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l3 + 8; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = $l3 + 12; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
C5201::f5201(($l1 + 160) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t10)[1], unpack('V', $__astroCompiler_M, $t11)[1]);
break 2;
} while (false);
$t12 = $l0 + 12; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
C4887::f4887($l1, unpack('V', $__astroCompiler_M, $t12)[1], 0);
} while (false);
do {
$t13 = $l0 + 25; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$t14 = ((ord($__astroCompiler_M[$t13])) === 0);
if ($t14) { break 1; }
C4747::f4747(($l1 + 160) & 0xFFFFFFFF, 63);
} while (false);
do {
$t15 = $l0 + 16; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = ((unpack('V', $__astroCompiler_M, $t15)[1]) === 0);
if ($t16) { break 1; }
C4756::f4756($l1);
C4748::f4748($l1);
$t17 = $l0 + 16; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
C4757::f4757(((unpack('V', $__astroCompiler_M, $t17)[1]) + 8) & 0xFFFFFFFF, $l1, $l2);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
