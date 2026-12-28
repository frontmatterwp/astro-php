<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5838 {
public static function f5838($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$l5 = 0;
$l6 = 0;
do {
do {
do {
$t0 = ($l1 !== 1);
if ($t0) { break 1; }
$t1 = C5739::f5739(($l3 + 248) & 0xFFFFFFFF, $l2);
C5690::f5690(($l4 + 8) & 0xFFFFFFFF, ($l3 + 204) & 0xFFFFFFFF, $t1);
$t2 = $l4 + 8; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ((ord($__astroCompiler_M[$t2])) !== 75);
if ($t3) { break 2; }
$t4 = $l4 + 12; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l5 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = ($l5 === 0);
if ($t5) { break 2; }
$l6 = $l2;
$t6 = $l5 + 92; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l5 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = ($l5 === 0);
if ($t7) { break 3; }
} while (false);
$t8 = $l0 + 4; $t9 = $l6; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l0; $t11 = $l5; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$__astroCompiler_G0 = ($l4 + 16) & 0xFFFFFFFF;
return;
} while (false);
C11809::f11809(1153420);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11809::f11809(1149240);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
