<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1601 {
public static function f1601($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
do {
$t0 = $l0 + 476; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
$t2 = $l0 + 514; $t3 = 1; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255);
} while (false);
C1554::f1554($l2, 174, $l1);
$t4 = $l1 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
C1680::f1680($l0, unpack('V', $__astroCompiler_M, $t4)[1], $l2);
$t5 = $l2 + 340; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = (unpack('V', $__astroCompiler_M, $t5)[1]); $t7 = 175; if ($t6 < 0 || $t6 + 2 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255);
$t8 = $l1 + 16; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l3 = ((unpack('V', $__astroCompiler_M, $t8)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t9 = $l1 + 12; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l4 = unpack('V', $__astroCompiler_M, $t9)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t10 = ($l3 === 0);
if ($t10) { break 2; }
C1600::f1600($l0, $l4, $l2);
$l3 = ($l3 + 4294967288) & 0xFFFFFFFF;
$l4 = ($l4 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t11 = $l1 + 28; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = ((unpack('V', $__astroCompiler_M, $t11)[1]) === 0);
if ($t12) { break 1; }
$t13 = $l2 + 340; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = (unpack('V', $__astroCompiler_M, $t13)[1]); $t15 = 176; if ($t14 < 0 || $t14 + 2 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255);
$t16 = $l1 + 28; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
C1681::f1681($l0, unpack('V', $__astroCompiler_M, $t16)[1], $l2);
} while (false);
$t17 = $l2 + 340; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = $l2 + 340; $t19 = ((unpack('V', $__astroCompiler_M, $t17)[1]) + 4294967288) & 0xFFFFFFFF; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
