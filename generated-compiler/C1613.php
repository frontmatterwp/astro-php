<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1613 {
public static function f1613($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
C1738::f1738($l0, $l1, $l2);
do {
$t0 = $l1 + 36; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l3;
if ($t1) { break 1; }
C11809::f11809(1095664);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t2 = $l2 + 308; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l4 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l2 + 308; $t4 = $l3; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
C1554::f1554($l2, 74, $l1);
C1739::f1739($l0, ($l1 + 8) & 0xFFFFFFFF, $l2);
$t5 = $l2 + 340; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = (unpack('V', $__astroCompiler_M, $t5)[1]); $t7 = 75; if ($t6 < 0 || $t6 + 2 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255);
C1558::f1558($l0, ($l1 + 16) & 0xFFFFFFFF, $l2);
$t8 = $l2 + 340; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = (unpack('V', $__astroCompiler_M, $t8)[1]); $t10 = 76; if ($t9 < 0 || $t9 + 2 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255);
C1606::f1606($l0, ($l1 + 24) & 0xFFFFFFFF, $l2);
$t11 = $l2 + 308; $t12 = $l4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l2 + 340; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = $l2 + 340; $t15 = ((unpack('V', $__astroCompiler_M, $t13)[1]) + 4294967288) & 0xFFFFFFFF; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
