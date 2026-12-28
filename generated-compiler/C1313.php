<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1313 {
public static function f1313($l0, $l1, $l2) {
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
$l3 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
C2716::f2716(($l3 + 16) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t0)[1], unpack('V', $__astroCompiler_M, $t1)[1], $l2, 1106764);
$t2 = $l3 + 28; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l4 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l3 + 24; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l5 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l3 + 16; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l3 + 20; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
C2716::f2716(($l3 + 16) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t4)[1], unpack('V', $__astroCompiler_M, $t5)[1], $l1, 1106780);
do {
$t6 = $l3 + 28; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l6 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = ($l6 === 0);
if ($t7) { break 1; }
$l7 = ($l0 + 12) & 0xFFFFFFFF;
$t8 = $l3 + 24; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l8 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l0 + 20; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = $l0 + 24; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l0 = (((unpack('V', $__astroCompiler_M, $t9)[1]) + (unpack('V', $__astroCompiler_M, $t10)[1])) & 0xFFFFFFFF) >> (1 & 31);
do {
do {
$t11 = ($l1 >= $l6);
if ($t11) { break 1; }
$t12 = ((($l4 + $l1) & 0xFFFFFFFF) < $l0);
if ($t12) { break 2; }
} while (false);
do {
$t13 = ((($l6 + $l4) & 0xFFFFFFFF) < $l0);
if ($t13) { break 1; }
$t14 = $l3 + 16; $t15 = $l2; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l3 + 24; $t17 = $l1; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l3 + 20; $t19 = ($l2 - $l1) & 0xFFFFFFFF; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
C1304::f1304($l7, ($l3 + 16) & 0xFFFFFFFF);
break 3;
} while (false);
$l0 = __mul32($l6, 24);
$l6 = $l1;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t20 = ($l0 === 0);
if ($t20) { break 2; }
$t21 = $l8 + 20; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
C1295::f1295(($l3 + 8) & 0xFFFFFFFF, $l7, unpack('V', $__astroCompiler_M, $t21)[1], $l6);
do {
$t22 = $l3 + 8; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l9 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = ($l9 === 0);
if ($t23) { break 1; }
$t24 = $l3 + 12; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
C3132::f3132(($l3 + 16) & 0xFFFFFFFF, $l9, unpack('V', $__astroCompiler_M, $t24)[1]);
} while (false);
$l8 = ($l8 + 24) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l0 = ($l0 + 4294967272) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = __mul32($l4, 24);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t25 = ($l8 === 0);
if ($t25) { break 3; }
$t26 = $l5 + 20; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
C3133::f3133($l7, unpack('V', $__astroCompiler_M, $t26)[1], $l2, $l1);
$l8 = ($l8 + 4294967272) & 0xFFFFFFFF;
$l5 = ($l5 + 24) & 0xFFFFFFFF;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t27 = $l3 + 20; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l1 = unpack('V', $__astroCompiler_M, $t27)[1];
$t28 = $l3 + 16; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l2 = unpack('V', $__astroCompiler_M, $t28)[1];
C3104::f3104($l7);
C1533::f1533($l7, $l2, $l1);
C1533::f1533($l7, $l5, $l4);
} while (false);
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
