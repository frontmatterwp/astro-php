<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1680 {
public static function f1680($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
C1775::f1775($l0, $l1, $l2);
C1554::f1554($l2, 177, $l1);
C1744::f1744($l0, ($l1 + 8) & 0xFFFFFFFF, $l2);
do {
$t0 = $l1 + 16; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) === 0);
if ($t1) { break 1; }
$t2 = $l2 + 340; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = (unpack('V', $__astroCompiler_M, $t2)[1]); $t4 = 178; if ($t3 < 0 || $t3 + 2 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255);
$t5 = $l1 + 16; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
C1559::f1559($l0, unpack('V', $__astroCompiler_M, $t5)[1], $l2);
} while (false);
$t6 = $l2 + 340; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = (unpack('V', $__astroCompiler_M, $t6)[1]); $t8 = 179; if ($t7 < 0 || $t7 + 2 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255);
$t9 = $l1 + 24; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l3 = ((unpack('V', $__astroCompiler_M, $t9)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t10 = $l1 + 20; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l1 = unpack('V', $__astroCompiler_M, $t10)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t11 = ($l3 === 0);
if ($t11) { break 2; }
C1767::f1767($l0, $l1, $l2);
$l3 = ($l3 + 4294967288) & 0xFFFFFFFF;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t12 = $l2 + 340; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = $l2 + 340; $t14 = ((unpack('V', $__astroCompiler_M, $t12)[1]) + 4294967288) & 0xFFFFFFFF; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
