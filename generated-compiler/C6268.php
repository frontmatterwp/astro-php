<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6268 {
public static function f6268($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l3 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l5 = unpack('V', $__astroCompiler_M, $t1)[1];
C6124::f6124(($l3 + 12) & 0xFFFFFFFF, $l5, $l2);
$l6 = __mul32($l5, 52);
$t2 = $l3 + 20; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
$l8 = unpack('P', $__astroCompiler_M, $t2)[1];
$t3 = $l3 + 12; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l7 = unpack('V', $__astroCompiler_M, $t3)[1];
$l1 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t4 = ($l6 === $l1);
if ($t4) { break 2; }
C6571::f6571(($l3 + 12) & 0xFFFFFFFF, ($l4 + $l1) & 0xFFFFFFFF, $l2);
__copy($__astroCompiler_M, ($l7 + $l1) & 0xFFFFFFFF, ($l3 + 12) & 0xFFFFFFFF, 52);
$l1 = ($l1 + 52) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t5 = $l0 + 8; $t6 = $l8; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
__st64($__astroCompiler_M, $t5, $t6);
$t7 = $l0 + 4; $t8 = $l5; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0; $t10 = $l7; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$__astroCompiler_G0 = ($l3 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
