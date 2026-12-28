<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4743 {
public static function f4743($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
do {
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = (unpack('V', $__astroCompiler_M, $t1)[1]); if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ((ord($__astroCompiler_M[$t2])) === 0);
if ($t3) { break 1; }
$t4 = $l3; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
C4744::f4744($l1, unpack('V', $__astroCompiler_M, $t4)[1]);
C4745::f4745($l1);
} while (false);
$t5 = $l3; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = $l3 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
C4746::f4746($l1, unpack('V', $__astroCompiler_M, $t5)[1], unpack('V', $__astroCompiler_M, $t6)[1]);
$l4 = ($l1 + 160) & 0xFFFFFFFF;
C4747::f4747($l4, 123);
do {
$t7 = $l0 + 8; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l5 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l5; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = ((ord($__astroCompiler_M[$t8])) !== 1);
if ($t9) { break 1; }
$t10 = $l1 + 217; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$t11 = (ord($__astroCompiler_M[$t10])) & 1;
if ($t11) { break 1; }
$t12 = $l1 + 392; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = $l1 + 392; $t14 = ((unpack('V', $__astroCompiler_M, $t12)[1]) + 1) & 0xFFFFFFFF; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
} while (false);
C5931::f5931(($l2 + 8) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF);
$t15 = $l2 + 12; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l6 = ((unpack('V', $__astroCompiler_M, $t15)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t16 = $l0 + 12; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l7 = unpack('V', $__astroCompiler_M, $t16)[1];
$l8 = 0;
$t17 = $l2 + 8; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l9 = unpack('V', $__astroCompiler_M, $t17)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
$t18 = ($l6 === 0);
if ($t18) { break 1; }
$t19 = $l8;
if ($t19) { break 2; }
break 3;
} while (false);
do {
do {
$t20 = $l5; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$t21 = ord($__astroCompiler_M[$t20]);
if ($t21) { break 1; }
$t22 = $l0 + 16; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$t23 = (unpack('V', $__astroCompiler_M, $t22)[1]); if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = ((unpack('V', $__astroCompiler_M, $t23)[1]) === 0);
if ($t24) { break 2; }
C4748::f4748($l1);
break 2;
} while (false);
C4749::f4749($l1);
do {
$t25 = $l1 + 217; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$t26 = ord($__astroCompiler_M[$t25]);
if ($t26) { break 1; }
$t27 = $l1 + 392; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$t28 = $l1 + 392; $t29 = ((unpack('V', $__astroCompiler_M, $t27)[1]) + 4294967295) & 0xFFFFFFFF; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
} while (false);
C4745::f4745($l1);
} while (false);
C4747::f4747($l4, 125);
$t30 = $l3; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$t31 = $l3 + 4; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
C4750::f4750($l1, unpack('V', $__astroCompiler_M, $t30)[1], unpack('V', $__astroCompiler_M, $t31)[1]);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
C4751::f4751($l1);
} while (false);
do {
do {
$t32 = $l5; if ($t32 < 0 || $t32 + 1 > $__astroCompiler_N) __oob($t32);
$t33 = ord($__astroCompiler_M[$t32]);
if ($t33) { break 1; }
C4748::f4748($l1);
break 2;
} while (false);
C4749::f4749($l1);
C4745::f4745($l1);
} while (false);
$t34 = $l7; if ($t34 < 0 || $t34 + 1 > $__astroCompiler_N) __oob($t34);
C4752::f4752($l9, $l1, ord($__astroCompiler_M[$t34]));
$l8 = ($l8 + 4294967295) & 0xFFFFFFFF;
$l6 = ($l6 + 4294967288) & 0xFFFFFFFF;
$l9 = ($l9 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
