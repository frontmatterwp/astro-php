<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3223 {
public static function f3223($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
C2460::f2460($l0);
do {
do {
$t0 = $l0 + 16; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = unpack('V', $__astroCompiler_M, $t0)[1];
if ($t1) { break 1; }
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C2573::f2573(unpack('V', $__astroCompiler_M, $t2)[1], ($l0 + 20) & 0xFFFFFFFF);
break 2;
} while (false);
$l2 = ($l0 + 20) & 0xFFFFFFFF;
$t3 = C1287::f1287($l0, $l2);
$t4 = ($t3 === 0);
if ($t4) { break 1; }
do {
$t5 = $l0 + 24; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l3 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l0 + 20; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l4 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = ($l3 === $l4);
if ($t7) { break 1; }
C3115::f3115($l0, (($l3 - $l4) & 0xFFFFFFFF) >> (3 & 31));
$t8 = C1287::f1287($l0, $l2);
$t9 = ($t8 === 0);
if ($t9) { break 2; }
} while (false);
$t10 = $l0 + 8; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = (unpack('V', $__astroCompiler_M, $t10)[1]) + 12; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = $l1 + 20; $t13 = unpack('V', $__astroCompiler_M, $t11)[1]; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l1 + 16; $t15 = 0; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l1 + 8; $t17 = 4; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
__st64($__astroCompiler_M, $t16, $t17);
C2573::f2573(($l1 + 8) & 0xFFFFFFFF, $l2);
$t18 = $l1 + 8; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l3 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = $l1 + 24; $t20 = $l3; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l1 + 12; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l2 = unpack('V', $__astroCompiler_M, $t21)[1];
$t22 = $l1 + 28; $t23 = ($l3 + (($l2 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
do {
$t24 = ($l2 === 0);
if ($t24) { break 1; }
C3115::f3115($l0, $l2);
$t25 = C1286::f1286($l0, ($l1 + 24) & 0xFFFFFFFF);
} while (false);
C1330::f1330(($l1 + 24) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l1 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
