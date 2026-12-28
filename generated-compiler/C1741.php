<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1741 {
public static function f1741($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
do {
$t0 = $l0 + 476; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
$t2 = $l1 + 44; $t3 = 65280; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l1 + 32; $t5 = 0; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
} while (false);
C1554::f1554($l2, 116, $l1);
$t6 = $l1 + 12; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l3 = __mul32((unpack('V', $__astroCompiler_M, $t6)[1]), 20);
$t7 = $l1 + 8; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l4 = unpack('V', $__astroCompiler_M, $t7)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t8 = ($l3 === 0);
if ($t8) { break 2; }
C1555::f1555($l0, $l4, $l2);
$l3 = ($l3 + 4294967276) & 0xFFFFFFFF;
$l4 = ($l4 + 20) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l2 + 340; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = (unpack('V', $__astroCompiler_M, $t9)[1]); $t11 = 117; if ($t10 < 0 || $t10 + 2 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255);
C1705::f1705($l0, ($l1 + 24) & 0xFFFFFFFF, $l2);
do {
$t12 = $l1 + 32; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = ((unpack('V', $__astroCompiler_M, $t12)[1]) === 0);
if ($t13) { break 1; }
$t14 = $l2 + 340; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = (unpack('V', $__astroCompiler_M, $t14)[1]); $t16 = 118; if ($t15 < 0 || $t15 + 2 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255);
$t17 = $l1 + 32; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
C1596::f1596($l0, unpack('V', $__astroCompiler_M, $t17)[1], $l2);
} while (false);
do {
$t18 = $l1 + 36; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = ((unpack('V', $__astroCompiler_M, $t18)[1]) === 0);
if ($t19) { break 1; }
$t20 = $l2 + 340; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = (unpack('V', $__astroCompiler_M, $t20)[1]); $t22 = 119; if ($t21 < 0 || $t21 + 2 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255);
$t23 = $l1 + 36; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
C1558::f1558($l0, unpack('V', $__astroCompiler_M, $t23)[1], $l2);
} while (false);
$t24 = $l2 + 340; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$t25 = $l2 + 340; $t26 = ((unpack('V', $__astroCompiler_M, $t24)[1]) + 4294967288) & 0xFFFFFFFF; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
