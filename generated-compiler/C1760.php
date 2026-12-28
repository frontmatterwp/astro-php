<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1760 {
public static function f1760($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
$t0 = $l0 + 848; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 1);
if ($t1) { break 1; }
$t2 = $l1 + 41; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = C6174::f6174(ord($__astroCompiler_M[$t2]));
$t4 = $t3;
if ($t4) { break 1; }
$l0 = ($l0 + 720) & 0xFFFFFFFF;
C3008::f3008(($l3 + 8) & 0xFFFFFFFF, $l0, $l1, $l2);
$t5 = $l3 + 8; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$l4 = ord($__astroCompiler_M[$t5]);
$t6 = ($l4 === 255);
if ($t6) { break 1; }
$t7 = $l3 + 12; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l5 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l2 + 352; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = C2783::f2783(unpack('V', $__astroCompiler_M, $t8)[1]);
$l6 = $t9;
$t10 = $l1 + 43; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
C3014::f3014($l0, ord($__astroCompiler_M[$t10]), ($l1 + 24) & 0xFFFFFFFF, 1, $l6, $l4, $l5, $l2);
} while (false);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
