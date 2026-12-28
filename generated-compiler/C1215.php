<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1215 {
public static function f1215($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
C1212::f1212(($l3 + 4) & 0xFFFFFFFF, $l1, $l2, ((unpack('V', $__astroCompiler_M, $t0)[1]) + 1) & 0xFFFFFFFF);
do {
$t1 = $l3 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l2 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = ($l2 === 0);
if ($t2) { break 1; }
$t3 = $l0; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = $l3 + 12; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l3 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
C70::f70(((unpack('V', $__astroCompiler_M, $t3)[1]) - (unpack('V', $__astroCompiler_M, $t4)[1])) & 0xFFFFFFFF, $l2, unpack('V', $__astroCompiler_M, $t5)[1]);
} while (false);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
