<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4223 {
public static function f4223($l0) {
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
$t0 = C4007::f4007($l0);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = $l0 + 288; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
$l6 = unpack('P', $__astroCompiler_M, $t2)[1];
C3552::f3552($l0, 107);
$l3 = ($l6 & 0xFFFFFFFF);
C3589::f3589(($l1 + 8) & 0xFFFFFFFF, $l0, 130, 100, $l3, ((__shru64($l6, 32)) & 0xFFFFFFFF));
$t3 = $l1 + 16; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$l6 = unpack('P', $__astroCompiler_M, $t3)[1];
$t4 = $l1 + 12; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l2 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l1 + 8; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l4 = unpack('V', $__astroCompiler_M, $t5)[1];
C3552::f3552($l0, 130);
$t6 = $l0 + 548; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l5 = unpack('V', $__astroCompiler_M, $t6)[1];
do {
$t7 = $l2;
if ($t7) { break 1; }
$t8 = C4427::f4427($l3, $l5);
C3573::f3573(($l0 + 320) & 0xFFFFFFFF, $t8);
} while (false);
$t9 = $l0 + 544; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l0 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l1 + 16; $t11 = $l6; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
__st64($__astroCompiler_M, $t10, $t11);
$t12 = $l1 + 12; $t13 = $l2; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l1 + 8; $t15 = $l4; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = C2775::f2775($l0, $l3, $l5, ($l1 + 8) & 0xFFFFFFFF);
$l2 = $t16;
} while (false);
$__astroCompiler_G0 = ($l1 + 32) & 0xFFFFFFFF;
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
