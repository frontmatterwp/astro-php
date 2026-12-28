<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2362 {
public static function f2362($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
C2044::f2044($l0, $l1, ($l1 + 36) & 0xFFFFFFFF);
C2050::f2050($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t0 = $l1 + 16; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
C2045::f2045($l0, ($l2 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t2 = $l1 + 20; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l2 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = ($l2 === 0);
if ($t3) { break 1; }
C2099::f2099($l0, $l2);
} while (false);
$t4 = $l1 + 24; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
C2098::f2098($l0, unpack('V', $__astroCompiler_M, $t4)[1]);
do {
$t5 = $l1 + 28; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l1 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = ($l1 === 0);
if ($t6) { break 1; }
C2052::f2052($l0, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
C2049::f2049($l0);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
