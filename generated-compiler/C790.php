<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C790 {
public static function f790($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
C11382::f11382(($l0 + 144) & 0xFFFFFFFF, 1083690, 6);
} while (false);
do {
do {
do {
$t1 = $l1 + 12; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l2 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l2 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = ((unpack('V', $__astroCompiler_M, $t2)[1]) !== 1);
if ($t3) { break 1; }
$t4 = $l2 + 24; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = unpack('V', $__astroCompiler_M, $t4)[1];
if ($t5) { break 1; }
C5931::f5931(($l3 + 8) & 0xFFFFFFFF, ($l2 + 8) & 0xFFFFFFFF);
$t6 = $l3 + 12; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = ((unpack('V', $__astroCompiler_M, $t6)[1]) === 0);
if ($t7) { break 1; }
$t8 = $l3 + 8; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l2 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
$t10 = $l2 + 24; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$t11 = ord($__astroCompiler_M[$t10]);
if ($t11) { break 1; }
$t12 = $l2 + 36; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = unpack('V', $__astroCompiler_M, $t12)[1];
if ($t13) { break 1; }
$t14 = $l2 + 32; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = unpack('V', $__astroCompiler_M, $t14)[1];
if ($t15) { break 1; }
$t16 = $l2 + 44; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$t17 = ((ord($__astroCompiler_M[$t16])) !== 1);
if ($t17) { break 2; }
} while (false);
$l2 = ($l0 + 144) & 0xFFFFFFFF;
C11382::f11382($l2, 1083705, 1);
$t18 = $l1 + 12; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
C775::f775($l0, unpack('V', $__astroCompiler_M, $t18)[1]);
C11382::f11382($l2, 1080236, 1);
break 2;
} while (false);
$t19 = $l1 + 12; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
C775::f775($l0, unpack('V', $__astroCompiler_M, $t19)[1]);
} while (false);
C11382::f11382(($l0 + 144) & 0xFFFFFFFF, 1085508, 4);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
