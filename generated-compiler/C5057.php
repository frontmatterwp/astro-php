<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5057 {
public static function f5057($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
$t0 = $l0 + 84; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 1);
if ($t1) { break 1; }
C5201::f5201(($l1 + 160) & 0xFFFFFFFF, 1142001, 5);
} while (false);
$l4 = ($l0 + 8) & 0xFFFFFFFF;
C3367::f3367(($l3 + 24) & 0xFFFFFFFF, $l4);
$t2 = $l3 + 24; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C4827::f4827(($l3 + 52) & 0xFFFFFFFF, $l1, unpack('V', $__astroCompiler_M, $t2)[1]);
do {
$t3 = $l3 + 52; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = ((unpack('V', $__astroCompiler_M, $t3)[1]) === 4294967295);
if ($t4) { break 1; }
$t5 = $l3 + 52; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
$t6 = $l3 + 64; $t7 = unpack('P', $__astroCompiler_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
__st64($__astroCompiler_M, $t6, $t7);
$t8 = $l3 + 60; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l5 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l3 + 72; $t10 = $l5; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l3 + 68; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
C4819::f4819($l1, unpack('V', $__astroCompiler_M, $t11)[1], $l5);
C4748::f4748($l1);
$t12 = $l1 + 398; $t13 = 0; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255);
C292::f292(($l3 + 64) & 0xFFFFFFFF);
} while (false);
C5058::f5058($l4, $l1, $l2);
C4889::f4889(($l3 + 16) & 0xFFFFFFFF, $l4, $l1);
$t14 = $l3 + 16; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
$t15 = $l3 + 36; $t16 = unpack('P', $__astroCompiler_M, $t14)[1]; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
__st64($__astroCompiler_M, $t15, $t16);
$l0 = ($l0 + 44) & 0xFFFFFFFF;
C4889::f4889(($l3 + 8) & 0xFFFFFFFF, $l0, $l1);
$t17 = $l3 + 8; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
$t18 = $l3 + 44; $t19 = unpack('P', $__astroCompiler_M, $t17)[1]; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
__st64($__astroCompiler_M, $t18, $t19);
do {
$t20 = C5055::f5055(($l3 + 36) & 0xFFFFFFFF, ($l3 + 44) & 0xFFFFFFFF);
$t21 = ($t20 === 0);
if ($t21) { break 1; }
C5201::f5201(($l1 + 160) & 0xFFFFFFFF, 1139879, 4);
C3367::f3367($l3, $l0);
$t22 = $l3; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
C4827::f4827(($l3 + 52) & 0xFFFFFFFF, $l1, unpack('V', $__astroCompiler_M, $t22)[1]);
do {
$t23 = $l3 + 52; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = ((unpack('V', $__astroCompiler_M, $t23)[1]) === 4294967295);
if ($t24) { break 1; }
$t25 = $l3 + 52; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
$t26 = $l3 + 64; $t27 = unpack('P', $__astroCompiler_M, $t25)[1]; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
__st64($__astroCompiler_M, $t26, $t27);
$t28 = $l3 + 60; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l4 = unpack('V', $__astroCompiler_M, $t28)[1];
$t29 = $l3 + 72; $t30 = $l4; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l3 + 68; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
C4819::f4819($l1, unpack('V', $__astroCompiler_M, $t31)[1], $l4);
C4748::f4748($l1);
$t32 = $l1 + 398; $t33 = 0; if ($t32 < 0 || $t32 + 1 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255);
C292::f292(($l3 + 64) & 0xFFFFFFFF);
} while (false);
C5058::f5058($l0, $l1, $l2);
} while (false);
$__astroCompiler_G0 = ($l3 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
