<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2446 {
public static function f2446($l0, $l1, $l2) {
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
$l3 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$l4 = 0;
$t0 = $l3 + 36; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3 + 28; $t3 = 4294967296; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
__st64($__astroCompiler_M, $t2, $t3);
C5931::f5931(($l3 + 16) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$l5 = ($l1 + 24) & 0xFFFFFFFF;
$t4 = $l3 + 20; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l6 = ((unpack('V', $__astroCompiler_M, $t4)[1]) << (5 & 31)) & 0xFFFFFFFF;
$t5 = $l3 + 16; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l7 = unpack('V', $__astroCompiler_M, $t5)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
do {
$t6 = ($l6 === 0);
if ($t6) { break 1; }
$t7 = $l7 + 16; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l8 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l8;
if ($t8) { break 2; }
$t9 = $l0; $t10 = 4294967294; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
break 3;
} while (false);
$t11 = $l3 + 36; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = $l0 + 8; $t13 = unpack('V', $__astroCompiler_M, $t11)[1]; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l3 + 28; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
$t15 = $l0; $t16 = unpack('P', $__astroCompiler_M, $t14)[1]; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
__st64($__astroCompiler_M, $t15, $t16);
break 6;
} while (false);
$t17 = $l7 + 20; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
C117::f117(($l3 + 28) & 0xFFFFFFFF, $l8, unpack('V', $__astroCompiler_M, $t17)[1]);
$t18 = $l1 + 28; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = ($l4 >= (unpack('V', $__astroCompiler_M, $t18)[1]));
if ($t19) { break 3; }
$t20 = C2494::f2494($l5, $l4, 1096020);
C2443::f2443(($l3 + 52) & 0xFFFFFFFF, $t20, $l2);
$t21 = $l3 + 52; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l8 = unpack('V', $__astroCompiler_M, $t21)[1];
$t22 = ($l8 !== 4294967294);
if ($t22) { break 2; }
$t23 = $l0; $t24 = 4294967294; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
} while (false);
C20::f20(($l3 + 28) & 0xFFFFFFFF);
break 4;
} while (false);
$t25 = $l3 + 56; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
$t26 = $l3 + 44; $t27 = unpack('P', $__astroCompiler_M, $t25)[1]; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
__st64($__astroCompiler_M, $t26, $t27);
$t28 = $l3 + 40; $t29 = $l8; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
C3367::f3367(($l3 + 8) & 0xFFFFFFFF, ($l3 + 40) & 0xFFFFFFFF);
$t30 = $l3 + 8; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$t31 = $l3 + 12; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
C117::f117(($l3 + 28) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t30)[1], unpack('V', $__astroCompiler_M, $t31)[1]);
C1510::f1510(($l3 + 40) & 0xFFFFFFFF);
} while (false);
$l7 = ($l7 + 32) & 0xFFFFFFFF;
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l6 = ($l6 + 4294967264) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l3 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
