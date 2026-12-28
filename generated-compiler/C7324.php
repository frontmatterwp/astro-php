<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7324 {
public static function f7324($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l1 < 1005);
if ($t1) { break 1; }
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l2 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = ($l2 < 1005);
if ($t3) { break 2; }
$t4 = ($l1 > $l2);
if ($t4) { break 3; }
} while (false);
return;
} while (false);
$t5 = $l0 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l3 = unpack('V', $__astroCompiler_M, $t5)[1];
do {
$t6 = ($l2 === 0);
if ($t6) { break 1; }
__copy($__astroCompiler_M, ($l0 + 4) & 0xFFFFFFFF, $l3, $l2);
} while (false);
C7245::f7245($l3, $l1);
$t7 = $l0; $t8 = $l2; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
return;
} while (false);
C7337::f7337($l0, $l2);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
