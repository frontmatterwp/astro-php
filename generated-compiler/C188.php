<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C188 {
public static function f188($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l2 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l2; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l5 = unpack('V', $__astroCompiler_M, $t1)[1];
do {
$t2 = ($l0 === $l1);
if ($t2) { break 1; }
$t3 = $l2 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l2 = ((unpack('V', $__astroCompiler_M, $t3)[1]) + (__mul32($l4, 12))) & 0xFFFFFFFF;
$l1 = __divu((($l1 - $l0) & 0xFFFFFFFF), 28);
$l4 = ($l4 + $l1) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t4 = (($l0 + 24) & 0xFFFFFFFF); if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = ((ord($__astroCompiler_M[$t4])) !== 1);
if ($t5) { break 1; }
C638::f638($l3, ($l0 + 12) & 0xFFFFFFFF);
$t6 = $l3; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l6 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l3 + 4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
C639::f639(($l3 + 28) & 0xFFFFFFFF, ($l6) ? $l6 : 1, ($l6) ? (unpack('V', $__astroCompiler_M, $t7)[1]) : 0);
$t8 = $l3 + 44; $t9 = 9; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l3 + 40; $t11 = ($l3 + 28) & 0xFFFFFFFF; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
C635::f635(($l3 + 16) & 0xFFFFFFFF, 1050682, ($l3 + 40) & 0xFFFFFFFF);
C140::f140(($l3 + 28) & 0xFFFFFFFF);
break 2;
} while (false);
C638::f638(($l3 + 8) & 0xFFFFFFFF, $l0);
$t12 = $l3 + 8; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l6 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = $l3 + 12; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
C640::f640(($l3 + 28) & 0xFFFFFFFF, ($l6) ? $l6 : 1, ($l6) ? (unpack('V', $__astroCompiler_M, $t13)[1]) : 0);
$t14 = $l3 + 44; $t15 = 9; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l3 + 40; $t17 = ($l3 + 28) & 0xFFFFFFFF; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
C635::f635(($l3 + 16) & 0xFFFFFFFF, 1050649, ($l3 + 40) & 0xFFFFFFFF);
C140::f140(($l3 + 28) & 0xFFFFFFFF);
} while (false);
$t18 = $l3 + 24; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = $l2 + 8; $t20 = unpack('V', $__astroCompiler_M, $t18)[1]; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l3 + 16; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
$t22 = $l2; $t23 = unpack('P', $__astroCompiler_M, $t21)[1]; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
__st64($__astroCompiler_M, $t22, $t23);
$l0 = ($l0 + 28) & 0xFFFFFFFF;
$l2 = ($l2 + 12) & 0xFFFFFFFF;
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t24 = $l1;
if ($t24) { continue 1; }
break;
}
} while (false);
$t25 = $l5; $t26 = $l4; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$__astroCompiler_G0 = ($l3 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
