<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5540 {
public static function f5540($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C5426::f5426($l0, 153, $l1);
C5925::f5925($l1, $l0);
C5564::f5564($l0, ($l1 + 8) & 0xFFFFFFFF);
C5427::f5427($l0, 0, ($l1 + 64) & 0xFFFFFFFF);
do {
$t0 = $l1 + 36; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l3 === 0);
if ($t1) { break 1; }
C5429::f5429($l0, $l3);
} while (false);
C5931::f5931(($l2 + 8) & 0xFFFFFFFF, ($l1 + 40) & 0xFFFFFFFF);
$t2 = $l2 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l3 = __mul32((unpack('V', $__astroCompiler_M, $t2)[1]), 24);
$t3 = $l2 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l4 = unpack('V', $__astroCompiler_M, $t3)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t4 = ($l3 === 0);
if ($t4) { break 2; }
C5922::f5922($l0, $l4);
$l3 = ($l3 + 4294967272) & 0xFFFFFFFF;
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t5 = $l1 + 56; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l3 = unpack('V', $__astroCompiler_M, $t5)[1];
C5426::f5426($l0, 154, $l3);
C5442::f5442($l0, ($l3 + 8) & 0xFFFFFFFF);
C5445::f5445($l0);
C5428::f5428($l0);
do {
$t6 = $l0 + 322; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = ((ord($__astroCompiler_M[$t6])) !== 1);
if ($t7) { break 1; }
C5888::f5888($l1, $l0);
} while (false);
C5445::f5445($l0);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
