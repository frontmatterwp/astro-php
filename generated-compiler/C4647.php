<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4647 {
public static function f4647($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l7 = 0;
do {
do {
$t0 = $l5; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l7 = ord($__astroCompiler_M[$t0]);
$t1 = ($l7 === 11);
if ($t1) { break 1; }
$t2 = ($l7 === 19);
if ($t2) { break 2; }
do {
$t3 = ($l7 === 64);
if ($t3) { break 1; }
C4646::f4646($l0, $l1, $l2, $l3, $l4, $l5, $l6);
return;
} while (false);
$t4 = $l5 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
C4646::f4646($l0, $l1, $l2, $l3, $l4, ((unpack('V', $__astroCompiler_M, $t4)[1]) + 8) & 0xFFFFFFFF, $l6);
return;
} while (false);
$t5 = $l5 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = (unpack('V', $__astroCompiler_M, $t5)[1]) + 20; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
C4645::f4645($l0, $l1, $l2, $l3, $l4, unpack('V', $__astroCompiler_M, $t6)[1], $l6);
return;
} while (false);
do {
$t7 = $l5 + 4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = (unpack('V', $__astroCompiler_M, $t7)[1]) + 52; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l5 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = ($l5 === 0);
if ($t9) { break 1; }
C4645::f4645($l0, $l1, $l2, $l3, $l4, $l5, $l6);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
