<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5059 {
public static function f5059($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
C4746::f4746($l1, unpack('V', $__astroCompiler_M, $t0)[1], unpack('V', $__astroCompiler_M, $t1)[1]);
$l4 = ($l1 + 160) & 0xFFFFFFFF;
$t2 = $l0 + 28; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l5 = ord($__astroCompiler_M[$t2]);
C5201::f5201($l4, ($l5) ? 1142284 : 1142190, ($l5) ? 6 : 4);
C4748::f4748($l1);
$t3 = $l0; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = $l0 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
C4746::f4746($l1, unpack('V', $__astroCompiler_M, $t3)[1], unpack('V', $__astroCompiler_M, $t4)[1]);
C4747::f4747($l4, 123);
do {
$t5 = $l0 + 12; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = ((unpack('V', $__astroCompiler_M, $t5)[1]) === 0);
if ($t6) { break 1; }
C4748::f4748($l1);
C5931::f5931(($l3 + 8) & 0xFFFFFFFF, ($l0 + 8) & 0xFFFFFFFF);
do {
$t7 = $l3 + 12; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l0 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = ($l0 === 0);
if ($t8) { break 1; }
$t9 = $l3 + 8; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l5 = unpack('V', $__astroCompiler_M, $t9)[1];
C5070::f5070($l5, $l1, $l1);
$l5 = ($l5 + 80) & 0xFFFFFFFF;
$l0 = ((__mul32($l0, 80)) + 4294967216) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t10 = ($l0 === 0);
if ($t10) { break 2; }
C4751::f4751($l1);
C4748::f4748($l1);
C5070::f5070($l5, $l1, $l1);
$l0 = ($l0 + 4294967216) & 0xFFFFFFFF;
$l5 = ($l5 + 80) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C4748::f4748($l1);
} while (false);
C4747::f4747($l4, 125);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
