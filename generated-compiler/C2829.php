<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2829 {
public static function f2829($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l3 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 28);
if ($t1) { break 1; }
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l4 = unpack('V', $__astroCompiler_M, $t2)[1];
C2823::f2823(($l3 + 32) & 0xFFFFFFFF, $l0, ($l4 + 8) & 0xFFFFFFFF, $l2);
do {
$t3 = $l3 + 32; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l0 = ord($__astroCompiler_M[$t3]);
$t4 = ($l0 === 255);
if ($t4) { break 1; }
$t5 = $l4 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l5 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l6 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l3 + 36; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l7 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l3 + 40; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$l8 = ord($__astroCompiler_M[$t8]);
$t9 = $l3 + 44; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l9 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l2 + 352; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l10 = unpack('V', $__astroCompiler_M, $t10)[1];
C2785::f2785(($l3 + 24) & 0xFFFFFFFF, $l10, 0, 0, 1);
$t11 = $l3 + 28; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l11 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l4 + 12; $t13 = $l9; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l4 + 8; $t15 = $l8; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255);
$t16 = $l2 + 352; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
C2616::f2616(($l3 + 16) & 0xFFFFFFFF, $l1, unpack('V', $__astroCompiler_M, $t16)[1]);
$t17 = $l3 + 16; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$t18 = $l3 + 20; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
C2781::f2781(($l3 + 8) & 0xFFFFFFFF, $l10, $l6, $l5, $l0, $l7, 0, $l11, ord($__astroCompiler_M[$t17]), unpack('V', $__astroCompiler_M, $t18)[1]);
$t19 = $l3 + 12; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$t20 = $l1 + 4; $t21 = unpack('V', $__astroCompiler_M, $t19)[1]; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l1; $t23 = 18; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255);
} while (false);
$__astroCompiler_G0 = ($l3 + 48) & 0xFFFFFFFF;
return;
} while (false);
C11753::f11753(1094512, 40, 1098424);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
