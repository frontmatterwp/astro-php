<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2170 {
public static function f2170($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$t0 = C6200::f6200($l1);
C2089::f2089($l0, ($l1 + 60) & 0xFFFFFFFF);
do {
$t1 = $l1 + 36; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = ($l3 === 0);
if ($t2) { break 1; }
C2090::f2090($l0, ($l3 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t3 = $l1 + 40; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l3 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = ($l3 === 0);
if ($t4) { break 1; }
C2160::f2160($l0, $l3);
} while (false);
$t5 = $l1 + 44; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
C2159::f2159($l0, unpack('V', $__astroCompiler_M, $t5)[1]);
do {
$t6 = $l1 + 48; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l3 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = ($l3 === 0);
if ($t7) { break 1; }
C2157::f2157($l0, ($l3 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t8 = $l1 + 52; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l1 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = ($l1 === 0);
if ($t9) { break 1; }
C2094::f2094($l0, ($l1 + 24) & 0xFFFFFFFF);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
