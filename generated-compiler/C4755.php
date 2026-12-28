<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4755 {
public static function f4755($l0, $l1, $l2) {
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
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l0 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$l5 = ($l1 + 160) & 0xFFFFFFFF;
C4747::f4747($l5, 60);
$l0 = ($l0 + 8) & 0xFFFFFFFF;
do {
$l6 = (int)(($l4 < 2));
$t1 = $l6;
if ($t1) { break 1; }
$t2 = $l1 + 217; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = (ord($__astroCompiler_M[$t2])) & 1;
if ($t3) { break 1; }
$t4 = $l1 + 392; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l1 + 392; $t6 = ((unpack('V', $__astroCompiler_M, $t4)[1]) + 1) & 0xFFFFFFFF; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
} while (false);
C5931::f5931(($l3 + 8) & 0xFFFFFFFF, $l0);
$t7 = $l3 + 12; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l0 = __mul32((unpack('V', $__astroCompiler_M, $t7)[1]), 60);
$l7 = 0;
$t8 = $l3 + 8; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l8 = unpack('V', $__astroCompiler_M, $t8)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
do {
$t9 = ($l0 === 0);
if ($t9) { break 1; }
$t10 = $l7;
if ($t10) { break 2; }
$t11 = ($l6 === 0);
if ($t11) { break 3; }
break 5;
} while (false);
do {
do {
$t12 = ($l4 > 1);
if ($t12) { break 1; }
$t13 = $l1 + 399; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$t14 = ((ord($__astroCompiler_M[$t13])) === 0);
if ($t14) { break 2; }
C4747::f4747($l5, 44);
break 2;
} while (false);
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
C4747::f4747($l5, 62);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
return;
} while (false);
C4751::f4751($l1);
$t20 = $l6;
if ($t20) { break 2; }
} while (false);
C4749::f4749($l1);
C4745::f4745($l1);
break 2;
} while (false);
C4748::f4748($l1);
} while (false);
C5015::f5015($l8, $l1, $l2);
$l7 = ($l7 + 4294967295) & 0xFFFFFFFF;
$l0 = ($l0 + 4294967236) & 0xFFFFFFFF;
$l8 = ($l8 + 60) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
