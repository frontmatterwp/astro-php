<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6946 {
public static function f6946($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l4 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$l5 = 0;
C7009::f7009(($l4 + 24) & 0xFFFFFFFF, $l0, 0);
do {
$t0 = $l4 + 24; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) !== 1);
if ($t1) { break 1; }
$t2 = $l4 + 28; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = ((unpack('V', $__astroCompiler_M, $t2)[1]) !== $l1);
if ($t3) { break 1; }
C7009::f7009(($l4 + 16) & 0xFFFFFFFF, $l0, 1);
$t4 = $l4 + 16; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = ((unpack('V', $__astroCompiler_M, $t4)[1]) !== 1);
if ($t5) { break 1; }
$t6 = $l4 + 20; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = ((unpack('V', $__astroCompiler_M, $t6)[1]) !== $l2);
if ($t7) { break 1; }
C7009::f7009(($l4 + 8) & 0xFFFFFFFF, $l0, 2);
$t8 = $l4 + 8; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = ((unpack('V', $__astroCompiler_M, $t8)[1]) !== 1);
if ($t9) { break 1; }
$t10 = $l4 + 12; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = ((unpack('V', $__astroCompiler_M, $t10)[1]) !== $l3);
if ($t11) { break 1; }
C6938::f6938($l0);
C6938::f6938($l0);
C6938::f6938($l0);
$l5 = 1;
} while (false);
$__astroCompiler_G0 = ($l4 + 32) & 0xFFFFFFFF;
return $l5;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
