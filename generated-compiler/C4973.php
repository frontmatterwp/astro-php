<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4973 {
public static function f4973($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l3 + 15; $t1 = $l2; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255);
$l4 = ($l1 + 160) & 0xFFFFFFFF;
C5201::f5201($l4, 1141710, 9);
C4769::f4769($l1);
C4770::f4770(($l0 + 8) & 0xFFFFFFFF, $l1, $l1);
do {
$t2 = $l0 + 36; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l5 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = ($l5 === 0);
if ($t3) { break 1; }
C4755::f4755($l5, $l1, $l2);
} while (false);
do {
$t4 = $l0 + 44; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = ((unpack('V', $__astroCompiler_M, $t4)[1]) === 0);
if ($t5) { break 1; }
C5201::f5201($l4, 1139824, 9);
C5931::f5931($l3, ($l0 + 40) & 0xFFFFFFFF);
$t6 = $l3 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l6 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = ($l6 === 0);
if ($t7) { break 1; }
$t8 = $l3; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l5 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = ($l5 === 0);
if ($t9) { break 1; }
C5028::f5028($l5, $l1, $l2);
$l7 = ($l5 + 24) & 0xFFFFFFFF;
$l5 = ((__mul32($l6, 24)) + 4294967272) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t10 = ($l5 === 0);
if ($t10) { break 2; }
C4751::f4751($l1);
C4748::f4748($l1);
C5028::f5028($l7, $l1, $l2);
$l5 = ($l5 + 4294967272) & 0xFFFFFFFF;
$l7 = ($l7 + 24) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C4748::f4748($l1);
$t11 = $l0 + 56; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l5 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l5 + 12; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l7 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = $l5; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = $l5 + 4; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
C4746::f4746($l1, unpack('V', $__astroCompiler_M, $t13)[1], unpack('V', $__astroCompiler_M, $t14)[1]);
C4747::f4747($l4, 123);
do {
do {
$t15 = ($l7 === 0);
if ($t15) { break 1; }
C4749::f4749($l1);
do {
$t16 = $l1 + 217; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$t17 = ord($__astroCompiler_M[$t16]);
if ($t17) { break 1; }
$t18 = $l1 + 392; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = $l1 + 392; $t20 = ((unpack('V', $__astroCompiler_M, $t18)[1]) + 1) & 0xFFFFFFFF; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
} while (false);
C4797::f4797($l0, ($l3 + 15) & 0xFFFFFFFF, $l1);
do {
$t21 = $l1 + 217; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$t22 = ord($__astroCompiler_M[$t21]);
if ($t22) { break 1; }
$t23 = $l1 + 392; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = $l1 + 392; $t25 = ((unpack('V', $__astroCompiler_M, $t23)[1]) + 4294967295) & 0xFFFFFFFF; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
} while (false);
C4745::f4745($l1);
break 2;
} while (false);
C4797::f4797($l0, ($l3 + 15) & 0xFFFFFFFF, $l1);
} while (false);
C4747::f4747($l4, 125);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
