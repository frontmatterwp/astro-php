<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4773 {
public static function f4773($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l3 + 15; $t1 = $l2; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255);
$t2 = $l0 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l2 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l0; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = $l0 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
C4746::f4746($l1, unpack('V', $__astroCompiler_M, $t3)[1], unpack('V', $__astroCompiler_M, $t4)[1]);
$l4 = ($l1 + 160) & 0xFFFFFFFF;
C4747::f4747($l4, 123);
do {
do {
$t5 = ($l2 === 0);
if ($t5) { break 1; }
C4749::f4749($l1);
do {
$t6 = $l1 + 217; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = ord($__astroCompiler_M[$t6]);
if ($t7) { break 1; }
$t8 = $l1 + 392; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = $l1 + 392; $t10 = ((unpack('V', $__astroCompiler_M, $t8)[1]) + 1) & 0xFFFFFFFF; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
} while (false);
C4774::f4774($l0, ($l3 + 15) & 0xFFFFFFFF, $l1);
do {
$t11 = $l1 + 217; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$t12 = ord($__astroCompiler_M[$t11]);
if ($t12) { break 1; }
$t13 = $l1 + 392; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = $l1 + 392; $t15 = ((unpack('V', $__astroCompiler_M, $t13)[1]) + 4294967295) & 0xFFFFFFFF; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
C4745::f4745($l1);
break 2;
} while (false);
C4774::f4774($l0, ($l3 + 15) & 0xFFFFFFFF, $l1);
} while (false);
C4747::f4747($l4, 125);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
