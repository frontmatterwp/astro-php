<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4912 {
public static function f4912($l0, $l1, $l2) {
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
$l9 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l0 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C4746::f4746($l1, unpack('V', $__astroCompiler_M, $t1)[1], unpack('V', $__astroCompiler_M, $t2)[1]);
$l5 = ($l1 + 160) & 0xFFFFFFFF;
C4747::f4747($l5, 91);
$l6 = ($l0 + 8) & 0xFFFFFFFF;
do {
$l7 = (int)(($l4 < 3));
$t3 = $l7;
if ($t3) { break 1; }
$t4 = $l1 + 217; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = (ord($__astroCompiler_M[$t4])) & 1;
if ($t5) { break 1; }
$t6 = $l1 + 392; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l1 + 392; $t8 = ((unpack('V', $__astroCompiler_M, $t6)[1]) + 1) & 0xFFFFFFFF; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
} while (false);
C5931::f5931(($l3 + 8) & 0xFFFFFFFF, $l6);
$t9 = $l3 + 12; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l8 = ((unpack('V', $__astroCompiler_M, $t9)[1]) << (4 & 31)) & 0xFFFFFFFF;
$l6 = 0;
$t10 = $l3 + 8; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l9 = unpack('V', $__astroCompiler_M, $t10)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
do {
$t11 = ($l8 === 0);
if ($t11) { break 1; }
$t12 = $l6;
if ($t12) { break 2; }
$t13 = ($l7 === 0);
if ($t13) { break 3; }
break 5;
} while (false);
do {
$t14 = ($l4 <= 2);
if ($t14) { break 1; }
C4749::f4749($l1);
do {
$t15 = $l1 + 217; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$t16 = ord($__astroCompiler_M[$t15]);
if ($t16) { break 1; }
$t17 = $l1 + 392; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = $l1 + 392; $t19 = ((unpack('V', $__astroCompiler_M, $t17)[1]) + 4294967295) & 0xFFFFFFFF; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
} while (false);
C4745::f4745($l1);
} while (false);
C4747::f4747($l5, 93);
$t20 = $l0; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = $l0 + 4; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
C4750::f4750($l1, unpack('V', $__astroCompiler_M, $t20)[1], unpack('V', $__astroCompiler_M, $t21)[1]);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
return;
} while (false);
C4751::f4751($l1);
$t22 = $l7;
if ($t22) { break 2; }
} while (false);
C4749::f4749($l1);
C4745::f4745($l1);
break 2;
} while (false);
C4748::f4748($l1);
} while (false);
C4913::f4913($l9, $l1, $l6);
do {
$t23 = $l0 + 12; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = ($l6 !== (((unpack('V', $__astroCompiler_M, $t23)[1]) + 4294967295) & 0xFFFFFFFF));
if ($t24) { break 1; }
$t25 = $l9; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$t26 = ((ord($__astroCompiler_M[$t25])) !== 65);
if ($t26) { break 1; }
C4751::f4751($l1);
} while (false);
$l9 = ($l9 + 16) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l8 = ($l8 + 4294967280) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
