<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5062 {
public static function f5062($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
C4746::f4746($l1, unpack('V', $__astroCompiler_M, $t0)[1], unpack('V', $__astroCompiler_M, $t1)[1]);
C4831::f4831($l3, $l1);
do {
$t2 = $l3; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ((ord($__astroCompiler_M[$t2])) === 0);
if ($t3) { break 1; }
do {
do {
$t4 = $l3 + 1; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$l4 = (ord($__astroCompiler_M[$t4])) & 255;
$t5 = ($l4 === 47);
if ($t5) { break 1; }
$t6 = ($l4 !== 60);
if ($t6) { break 3; }
$t7 = $l0 + 8; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l4 = unpack('V', $__astroCompiler_M, $t7)[1];
do {
do {
$t8 = $l0 + 12; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l5 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = ($l5 > 6);
if ($t9) { break 1; }
$t10 = ($l5 === 6);
if ($t10) { break 2; }
break 5;
} while (false);
$t11 = $l4 + 6; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$t12 = (__s32((__s8_32(ord($__astroCompiler_M[$t11])))) < __s32(4294967232));
if ($t12) { break 4; }
} while (false);
C7092::f7092(($l3 + 4) & 0xFFFFFFFF, $l4, 6);
$t13 = $l3 + 12; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = ((unpack('V', $__astroCompiler_M, $t13)[1]) !== 6);
if ($t14) { break 2; }
$t15 = $l3 + 8; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = C11702::f11702(unpack('V', $__astroCompiler_M, $t15)[1], 1139905, 6);
$l4 = $t16;
C4707::f4707(($l3 + 4) & 0xFFFFFFFF);
$t17 = $l4;
if ($t17) { break 3; }
} while (false);
C4769::f4769($l1);
break 2;
} while (false);
C4707::f4707(($l3 + 4) & 0xFFFFFFFF);
} while (false);
$l4 = ($l1 + 160) & 0xFFFFFFFF;
C4747::f4747($l4, 47);
$t18 = $l0 + 8; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = $l0 + 12; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
C5201::f5201($l4, unpack('V', $__astroCompiler_M, $t18)[1], unpack('V', $__astroCompiler_M, $t19)[1]);
C4747::f4747($l4, 47);
$t20 = $l0 + 20; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
C6156::f6156(($l3 + 4) & 0xFFFFFFFF, ord($__astroCompiler_M[$t20]));
$t21 = $l3 + 12; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
C5201::f5201($l4, ($l3 + 4) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t21)[1]);
$t22 = $l1 + 168; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$t23 = $l1 + 368; $t24 = unpack('V', $__astroCompiler_M, $t22)[1]; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
