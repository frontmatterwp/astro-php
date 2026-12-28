<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4815 {
public static function f4815($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
C4741::f4741($l1);
C4745::f4745($l1);
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
C4746::f4746($l1, unpack('V', $__astroCompiler_M, $t0)[1], unpack('V', $__astroCompiler_M, $t1)[1]);
$l4 = ($l1 + 160) & 0xFFFFFFFF;
do {
do {
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ((ord($__astroCompiler_M[$t2])) === 255);
if ($t3) { break 1; }
C5201::f5201($l4, 1142142, 4);
C4748::f4748($l1);
C4845::f4845($l1, ($l0 + 8) & 0xFFFFFFFF);
break 2;
} while (false);
C5201::f5201($l4, 1142135, 7);
} while (false);
C4756::f4756($l1);
$l4 = ($l0 + 16) & 0xFFFFFFFF;
do {
do {
do {
$t4 = $l0 + 20; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = ((unpack('V', $__astroCompiler_M, $t4)[1]) !== 1);
if ($t5) { break 1; }
C5931::f5931($l3, $l4);
$t6 = $l3 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = ((unpack('V', $__astroCompiler_M, $t6)[1]) === 0);
if ($t7) { break 3; }
$t8 = $l3; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
C4865::f4865($l1, unpack('V', $__astroCompiler_M, $t8)[1], 0, $l2);
break 2;
} while (false);
C4749::f4749($l1);
do {
$t9 = $l1 + 217; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = ord($__astroCompiler_M[$t9]);
if ($t10) { break 1; }
$t11 = $l1 + 392; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = $l1 + 392; $t13 = ((unpack('V', $__astroCompiler_M, $t11)[1]) + 1) & 0xFFFFFFFF; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
} while (false);
C5931::f5931(($l3 + 8) & 0xFFFFFFFF, $l4);
$t14 = $l3 + 12; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l0 = ((unpack('V', $__astroCompiler_M, $t14)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t15 = $l3 + 8; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l4 = unpack('V', $__astroCompiler_M, $t15)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t16 = ($l0 === 0);
if ($t16) { break 2; }
C4741::f4741($l1);
C4742::f4742($l4, $l1, $l2);
$l0 = ($l0 + 4294967288) & 0xFFFFFFFF;
$l4 = ($l4 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t17 = $l1 + 217; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$t18 = ord($__astroCompiler_M[$t17]);
if ($t18) { break 1; }
$t19 = $l1 + 392; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$t20 = $l1 + 392; $t21 = ((unpack('V', $__astroCompiler_M, $t19)[1]) + 4294967295) & 0xFFFFFFFF; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
return;
} while (false);
C11779::f11779(0, 0, 1142148);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
