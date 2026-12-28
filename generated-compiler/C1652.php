<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1652 {
public static function f1652($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
do {
$t0 = $l0 + 476; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
$t2 = $l1 + 16; $t3 = 0; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
} while (false);
C1554::f1554($l2, 22, $l1);
C1558::f1558($l0, ($l1 + 8) & 0xFFFFFFFF, $l2);
do {
$t4 = $l1 + 16; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = ((unpack('V', $__astroCompiler_M, $t4)[1]) === 0);
if ($t5) { break 1; }
$t6 = $l2 + 340; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = (unpack('V', $__astroCompiler_M, $t6)[1]); $t8 = 23; if ($t7 < 0 || $t7 + 2 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255);
$t9 = $l1 + 16; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
C1559::f1559($l0, unpack('V', $__astroCompiler_M, $t9)[1], $l2);
} while (false);
$t10 = $l2 + 340; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = (unpack('V', $__astroCompiler_M, $t10)[1]); $t12 = 24; if ($t11 < 0 || $t11 + 2 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255);
$t13 = $l1 + 24; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l3 = ((unpack('V', $__astroCompiler_M, $t13)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t14 = $l1 + 20; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l1 = unpack('V', $__astroCompiler_M, $t14)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t15 = ($l3 === 0);
if ($t15) { break 2; }
C1590::f1590($l0, $l1, $l2);
$l3 = ($l3 + 4294967288) & 0xFFFFFFFF;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t16 = $l2 + 340; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = $l2 + 340; $t18 = ((unpack('V', $__astroCompiler_M, $t16)[1]) + 4294967288) & 0xFFFFFFFF; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
