<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5848 {
public static function f5848($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
$t0 = C5794::f5794($l1);
$t1 = $t0 & 1;
if ($t1) { break 1; }
$t2 = $l1 + 116; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ((ord($__astroCompiler_M[$t2])) === 0);
if ($t3) { break 2; }
} while (false);
$t4 = $l0; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
C7111::f7111(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t4)[1], 4);
$t5 = $l2 + 12; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l0 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l2 + 8; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l3 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = C5313::f5313(1150094, 33);
$t8 = C6877::f6877($t7, $l3, $l0);
C5648::f5648($l1, $t8);
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
