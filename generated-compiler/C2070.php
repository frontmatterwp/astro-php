<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2070 {
public static function f2070($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$t0 = C6200::f6200($l1);
do {
$t1 = $l1 + 16; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = ((unpack('V', $__astroCompiler_M, $t1)[1]) === 0);
if ($t2) { break 1; }
C2063::f2063($l0, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t3 = $l1 + 36; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l3 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = ($l3 === 0);
if ($t4) { break 1; }
C2064::f2064($l0, ($l3 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t5 = $l1 + 40; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l3 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = ($l3 === 0);
if ($t6) { break 1; }
C2124::f2124($l0, $l3);
} while (false);
$t7 = $l1 + 44; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
C2123::f2123($l0, unpack('V', $__astroCompiler_M, $t7)[1]);
do {
$t8 = $l1 + 48; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l3 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = ($l3 === 0);
if ($t9) { break 1; }
C2071::f2071($l0, ($l3 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t10 = $l1 + 52; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l1 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = ($l1 === 0);
if ($t11) { break 1; }
C2068::f2068($l0, ($l1 + 24) & 0xFFFFFFFF);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
