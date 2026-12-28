<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4416 {
public static function f4416($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l1 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
$l2 = 0;
do {
$t0 = $l0 + 297; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = (ord($__astroCompiler_M[$t0])) & 1;
if ($t1) { break 1; }
$t2 = C4007::f4007($l0);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$t4 = $l0 + 288; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
$l6 = unpack('P', $__astroCompiler_M, $t4)[1];
C3552::f3552($l0, 107);
$l3 = ($l6 & 0xFFFFFFFF);
C3589::f3589(($l1 + 8) & 0xFFFFFFFF, $l0, 130, 100, $l3, ((__shru64($l6, 32)) & 0xFFFFFFFF));
$t5 = $l1 + 16; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
$l6 = unpack('P', $__astroCompiler_M, $t5)[1];
$t6 = $l1 + 12; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l2 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l1 + 8; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l4 = unpack('V', $__astroCompiler_M, $t7)[1];
C3552::f3552($l0, 130);
$t8 = $l0 + 548; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l5 = unpack('V', $__astroCompiler_M, $t8)[1];
do {
$t9 = $l2;
if ($t9) { break 1; }
$t10 = C4427::f4427($l3, $l5);
C3573::f3573(($l0 + 320) & 0xFFFFFFFF, $t10);
} while (false);
$t11 = $l0 + 544; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l0 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l1 + 16; $t13 = $l6; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
$t14 = $l1 + 12; $t15 = $l2; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l1 + 8; $t17 = $l4; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = C2775::f2775($l0, $l3, $l5, ($l1 + 8) & 0xFFFFFFFF);
$l2 = $t18;
} while (false);
$__astroCompiler_G0 = ($l1 + 32) & 0xFFFFFFFF;
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
