<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1771 {
public static function f1771($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
C1791::f1791($l0, $l1, $l2);
C1554::f1554($l2, 162, $l1);
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) === 31);
if ($t1) { break 1; }
C1624::f1624($l0, ($l1 + 8) & 0xFFFFFFFF, $l2);
} while (false);
$t2 = $l2 + 340; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = (unpack('V', $__astroCompiler_M, $t2)[1]); $t4 = 163; if ($t3 < 0 || $t3 + 2 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255);
$t5 = $l1 + 20; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l3 = __mul32((unpack('V', $__astroCompiler_M, $t5)[1]), 88);
$t6 = $l1 + 16; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l4 = unpack('V', $__astroCompiler_M, $t6)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t7 = ($l3 === 0);
if ($t7) { break 2; }
C1735::f1735($l0, $l4, $l2);
$l3 = ($l3 + 4294967208) & 0xFFFFFFFF;
$l4 = ($l4 + 88) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t8 = $l1 + 60; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = ((ord($__astroCompiler_M[$t8])) === 2);
if ($t9) { break 1; }
$t10 = $l2 + 340; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = (unpack('V', $__astroCompiler_M, $t10)[1]); $t12 = 164; if ($t11 < 0 || $t11 + 2 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255);
} while (false);
do {
$t13 = $l1 + 64; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = ((unpack('V', $__astroCompiler_M, $t13)[1]) === 0);
if ($t14) { break 1; }
$t15 = $l2 + 340; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = (unpack('V', $__astroCompiler_M, $t15)[1]); $t17 = 165; if ($t16 < 0 || $t16 + 2 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255);
$t18 = $l1 + 64; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
C1683::f1683($l0, unpack('V', $__astroCompiler_M, $t18)[1], $l2);
} while (false);
$t19 = $l2 + 340; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$t20 = $l2 + 340; $t21 = ((unpack('V', $__astroCompiler_M, $t19)[1]) + 4294967288) & 0xFFFFFFFF; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
