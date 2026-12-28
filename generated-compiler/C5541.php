<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5541 {
public static function f5541($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C5426::f5426($l0, 116, $l1);
C5918::f5918($l1, $l0);
C5564::f5564($l0, ($l1 + 8) & 0xFFFFFFFF);
C5426::f5426($l0, 117, ($l1 + 36) & 0xFFFFFFFF);
C5427::f5427($l0, 0, ($l1 + 64) & 0xFFFFFFFF);
C5931::f5931(($l2 + 8) & 0xFFFFFFFF, ($l1 + 44) & 0xFFFFFFFF);
$t0 = $l2 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = __mul32((unpack('V', $__astroCompiler_M, $t0)[1]), 28);
$t1 = $l2 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t2 = ($l3 === 0);
if ($t2) { break 2; }
C5908::f5908($l0, $l4);
$l3 = ($l3 + 4294967268) & 0xFFFFFFFF;
$l4 = ($l4 + 28) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C5428::f5428($l0);
C5445::f5445($l0);
do {
$t3 = $l0 + 322; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ((ord($__astroCompiler_M[$t3])) !== 1);
if ($t4) { break 1; }
C5884::f5884($l1, $l0);
} while (false);
C5445::f5445($l0);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
