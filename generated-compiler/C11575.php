<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11575 {
public static function f11575($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l3 = ($__astroCompiler_G0 - 416) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
do {
do {
$t0 = ($l2 > 383);
if ($t0) { break 1; }
do {
$t1 = ($l2 === 0);
if ($t1) { break 1; }
__copy($__astroCompiler_M, ($l3 + 20) & 0xFFFFFFFF, $l1, $l2);
} while (false);
$t2 = (((($l3 + 20) & 0xFFFFFFFF) + $l2) & 0xFFFFFFFF); $t3 = 0; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255);
C11785::f11785(($l3 + 404) & 0xFFFFFFFF, ($l3 + 20) & 0xFFFFFFFF, ($l2 + 1) & 0xFFFFFFFF);
do {
$t4 = $l3 + 404; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = ((unpack('V', $__astroCompiler_M, $t4)[1]) !== 1);
if ($t5) { break 1; }
$l2 = 4294967294;
$t6 = $l3 + 8; $t7 = 4294967294; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = 0 + 1234352; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$t9 = $l3 + 12; $t10 = unpack('P', $__astroCompiler_M, $t8)[1]; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
__st64($__astroCompiler_M, $t9, $t10);
break 3;
} while (false);
do {
$t11 = $l3 + 408; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = C11654::f11654(unpack('V', $__astroCompiler_M, $t11)[1]);
$l1 = $t12;
$t13 = ($l1 === 0);
if ($t13) { break 1; }
do {
do {
$t14 = C11711::f11711($l1);
$l2 = $t14;
$t15 = $l2;
if ($t15) { break 1; }
$l4 = 1;
break 2;
} while (false);
C73::f73();
$t16 = C69::f69($l2, 1);
$l4 = $t16;
$t17 = ($l4 === 0);
if ($t17) { break 5; }
$t18 = ($l2 === 0);
if ($t18) { break 1; }
__copy($__astroCompiler_M, $l4, $l1, $l2);
} while (false);
$t19 = $l3 + 16; $t20 = $l2; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l3 + 12; $t22 = $l4; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l3 + 8; $t24 = $l2; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
break 3;
} while (false);
$l2 = 4294967295;
$t25 = $l3 + 8; $t26 = 4294967295; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
break 2;
} while (false);
C11536::f11536(($l3 + 8) & 0xFFFFFFFF, $l1, $l2);
$t27 = $l3 + 8; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l2 = unpack('V', $__astroCompiler_M, $t27)[1];
} while (false);
do {
$t28 = ($l2 === 4294967294);
if ($t28) { break 1; }
$t29 = $l3 + 12; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
$t30 = $l0 + 4; $t31 = unpack('P', $__astroCompiler_M, $t29)[1]; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
__st64($__astroCompiler_M, $t30, $t31);
$t32 = $l0; $t33 = $l2; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
break 3;
} while (false);
do {
$t34 = $l3 + 12; if ($t34 < 0 || $t34 + 1 > $__astroCompiler_N) __oob($t34);
$t35 = ((ord($__astroCompiler_M[$t34])) !== 3);
if ($t35) { break 1; }
C11860::f11860(($l3 + 16) & 0xFFFFFFFF);
} while (false);
$t36 = $l0; $t37 = 4294967295; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
break 2;
} while (false);
C11727::f11727(1, $l2);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l3 + 416) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
