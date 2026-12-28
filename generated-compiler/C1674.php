<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1674 {
public static function f1674($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
C1554::f1554($l2, 226, $l1);
C1556::f1556(($l0 + 852) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF, $l2);
do {
$t0 = $l1 + 52; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l3 === 0);
if ($t1) { break 1; }
$t2 = $l2 + 308; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l4 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l2 + 308; $t4 = $l3; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
do {
$t5 = $l1 + 36; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = ((unpack('V', $__astroCompiler_M, $t5)[1]) === 0);
if ($t6) { break 1; }
$t7 = $l2 + 340; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = (unpack('V', $__astroCompiler_M, $t7)[1]); $t9 = 227; if ($t8 < 0 || $t8 + 2 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255);
$t10 = $l1 + 36; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
C1557::f1557($l0, unpack('V', $__astroCompiler_M, $t10)[1], $l2);
} while (false);
$t11 = $l2 + 340; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = (unpack('V', $__astroCompiler_M, $t11)[1]); $t13 = 228; if ($t12 < 0 || $t12 + 2 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255);
C1567::f1567($l0, ($l1 + 40) & 0xFFFFFFFF, $l2);
$t14 = $l2 + 308; $t15 = $l4; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l2 + 340; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = $l2 + 340; $t18 = ((unpack('V', $__astroCompiler_M, $t16)[1]) + 4294967288) & 0xFFFFFFFF; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
return;
} while (false);
C11809::f11809(1095840);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
