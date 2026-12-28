<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5800 {
public static function f5800($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l0 + 108; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 320; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = C5722::f5722(($l0 + 204) & 0xFFFFFFFF, 0, $l1, unpack('V', $__astroCompiler_M, $t0)[1], ord($__astroCompiler_M[$t1]));
$t3 = $l0 + 104; $t4 = 4294967295; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
do {
do {
$t5 = $l0 + 116; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = C7115::f7115(unpack('V', $__astroCompiler_M, $t5)[1]);
$t7 = $t6;
if ($t7) { break 1; }
$l3 = 2;
$t8 = C6132::f6132($l1);
$t9 = ($t8 === 0);
if ($t9) { break 2; }
} while (false);
$l3 = 3;
} while (false);
$t10 = $l0 + 104; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = C5785::f5785(($l0 + 120) & 0xFFFFFFFF, 0, unpack('V', $__astroCompiler_M, $t10)[1], $l3);
$l3 = $t11;
$t12 = $l1 + 88; $t13 = $l3; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l0 + 108; $t15 = $l3; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
do {
$t16 = $l1 + 40; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = ((unpack('V', $__astroCompiler_M, $t16)[1]) === 0);
if ($t17) { break 1; }
C5832::f5832($l0, ($l1 + 32) & 0xFFFFFFFF);
} while (false);
C5931::f5931(($l2 + 8) & 0xFFFFFFFF, ($l1 + 52) & 0xFFFFFFFF);
$t18 = $l2 + 12; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l3 = __mul32((unpack('V', $__astroCompiler_M, $t18)[1]), 52);
$t19 = $l2 + 8; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l4 = unpack('V', $__astroCompiler_M, $t19)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t20 = ($l3 === 0);
if ($t20) { break 2; }
C5833::f5833($l0, $l4);
$l3 = ($l3 + 4294967244) & 0xFFFFFFFF;
$l4 = ($l4 + 52) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C5535::f5535($l0, ($l1 + 68) & 0xFFFFFFFF);
C5795::f5795($l0);
do {
$t21 = $l0 + 322; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$t22 = ((ord($__astroCompiler_M[$t21])) !== 1);
if ($t22) { break 1; }
C5867::f5867($l0);
C5857::f5857($l1, $l0);
C5869::f5869($l0);
C5891::f5891($l1, $l0);
} while (false);
C5445::f5445($l0);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
