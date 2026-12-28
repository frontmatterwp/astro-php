<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3644 {
public static function f3644($l0) {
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
$t0 = $l0 + 288; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
do {
do {
$t1 = C4007::f4007($l0);
$t2 = ($t1 === 0);
if ($t2) { break 1; }
$t3 = $l0 + 288; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$l6 = unpack('P', $__astroCompiler_M, $t3)[1];
C3552::f3552($l0, 107);
C3589::f3589(($l1 + 8) & 0xFFFFFFFF, $l0, 130, 100, ($l6 & 0xFFFFFFFF), ((__shru64($l6, 32)) & 0xFFFFFFFF));
$t4 = $l1 + 16; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
$l6 = unpack('P', $__astroCompiler_M, $t4)[1];
$t5 = $l1 + 12; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l3 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l1 + 8; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l4 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = C4011::f4011($l0);
$t8 = (($t7 & 255) === 106);
if ($t8) { break 1; }
$t9 = C4009::f4009($l0);
C3552::f3552($l0, 130);
$t10 = C4437::f4437($l0);
$t11 = ($t10 === 0);
if ($t11) { break 1; }
$t12 = $l0 + 548; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l5 = unpack('V', $__astroCompiler_M, $t12)[1];
do {
$t13 = $l3;
if ($t13) { break 1; }
$t14 = C4427::f4427($l2, $l5);
C3573::f3573(($l0 + 320) & 0xFFFFFFFF, $t14);
} while (false);
$t15 = $l0 + 544; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l0 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = $l1 + 16; $t17 = $l6; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
__st64($__astroCompiler_M, $t16, $t17);
$t18 = $l1 + 12; $t19 = $l3; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l1 + 8; $t21 = $l4; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = C2775::f2775($l0, $l2, $l5, ($l1 + 8) & 0xFFFFFFFF);
$l0 = $t22;
break 2;
} while (false);
$t23 = C3514::f3514($l0);
$l0 = $t23;
} while (false);
$__astroCompiler_G0 = ($l1 + 32) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
