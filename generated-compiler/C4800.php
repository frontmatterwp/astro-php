<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4800 {
public static function f4800($l0, $l1, $l2) {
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
C5931::f5931(($l3 + 8) & 0xFFFFFFFF, ($l0 + 8) & 0xFFFFFFFF);
$t0 = $l3 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = __mul32((unpack('V', $__astroCompiler_M, $t0)[1]), 28);
$t1 = $l1; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l5 = ord($__astroCompiler_M[$t1]);
$l6 = 0;
$t2 = $l3 + 8; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l1 = unpack('V', $__astroCompiler_M, $t2)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t3 = ($l4 === 0);
if ($t3) { break 2; }
$t4 = $l1; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
C4744::f4744($l2, unpack('V', $__astroCompiler_M, $t4)[1]);
C4745::f4745($l2);
C4801::f4801($l1, $l2, $l5);
do {
$t5 = $l0 + 12; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = ($l6 === (((unpack('V', $__astroCompiler_M, $t5)[1]) + 4294967295) & 0xFFFFFFFF));
if ($t6) { break 1; }
C4751::f4751($l2);
} while (false);
$l1 = ($l1 + 28) & 0xFFFFFFFF;
C4749::f4749($l2);
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l4 = ($l4 + 4294967268) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
