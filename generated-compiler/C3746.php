<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3746 {
public static function f3746($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$t0 = $l4 + 12; $t1 = $l2; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t2 = ($l1 === $l2);
if ($t2) { break 2; }
$l5 = ($l1 + 16) & 0xFFFFFFFF;
$t3 = $l4 + 8; $t4 = $l5; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = (($l1 + 13) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$l6 = ord($__astroCompiler_M[$t5]);
$t6 = ($l6 === 2);
if ($t6) { break 2; }
$t7 = (($l1 + 14) & 0xFFFFFFFF); if ($t7 < 0 || $t7 + 2 > $__astroCompiler_N) __oob($t7);
$l7 = (ord($__astroCompiler_M[$t7]) | (ord($__astroCompiler_M[$t7 + 1]) << 8));
$t8 = $l1 + 5; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$t9 = $l4 + 21; $t10 = unpack('P', $__astroCompiler_M, $t8)[1]; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
__st64($__astroCompiler_M, $t9, $t10);
$t11 = $l1; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$t12 = $l4 + 16; $t13 = unpack('P', $__astroCompiler_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
do {
$t14 = $l0 + 4; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l1 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = $l0 + 8; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = ($l1 !== (unpack('V', $__astroCompiler_M, $t15)[1]));
if ($t16) { break 1; }
C3747::f3747($l0, ($l4 + 8) & 0xFFFFFFFF);
} while (false);
$t17 = $l0 + 4; $t18 = ($l1 + 1) & 0xFFFFFFFF; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l1 = ((unpack('V', $__astroCompiler_M, $t19)[1]) + (($l1 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t20 = $l4 + 16; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
$t21 = $l1; $t22 = unpack('P', $__astroCompiler_M, $t20)[1]; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
__st64($__astroCompiler_M, $t21, $t22);
$t23 = $l4 + 21; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
$t24 = $l1 + 5; $t25 = unpack('P', $__astroCompiler_M, $t23)[1]; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
__st64($__astroCompiler_M, $t24, $t25);
$t26 = $l1 + 14; $t27 = $l7; if ($t26 < 0 || $t26 + 2 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255);
$t28 = $l1 + 13; $t29 = $l6; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255);
$l1 = $l5;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l4 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
