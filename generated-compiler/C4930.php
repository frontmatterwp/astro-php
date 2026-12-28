<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4930 {
public static function f4930($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
$t0 = $l0 + 32; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) === 0);
if ($t1) { break 1; }
C5201::f5201(($l1 + 160) & 0xFFFFFFFF, 1141675, 9);
} while (false);
$l4 = ($l1 + 160) & 0xFFFFFFFF;
C4747::f4747($l4, 91);
C5931::f5931(($l3 + 8) & 0xFFFFFFFF, ($l0 + 8) & 0xFFFFFFFF);
$t2 = $l3 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l5 = __mul32((unpack('V', $__astroCompiler_M, $t2)[1]), 24);
$l6 = 0;
$t3 = $l3 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l7 = unpack('V', $__astroCompiler_M, $t3)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t4 = ($l5 === 0);
if ($t4) { break 1; }
$t5 = ($l6 === 0);
if ($t5) { break 2; }
C4747::f4747($l4, 44);
C4748::f4748($l1);
break 2;
} while (false);
C4747::f4747($l4, 93);
C4756::f4756($l1);
C4748::f4748($l1);
$t6 = $l0 + 24; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
C4757::f4757(((unpack('V', $__astroCompiler_M, $t6)[1]) + 8) & 0xFFFFFFFF, $l1, $l2);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
return;
} while (false);
$t7 = $l7 + 8; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = $l7 + 12; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
C5201::f5201($l4, unpack('V', $__astroCompiler_M, $t7)[1], unpack('V', $__astroCompiler_M, $t8)[1]);
C4756::f4756($l1);
C4748::f4748($l1);
$t9 = $l7 + 16; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
C4757::f4757(((unpack('V', $__astroCompiler_M, $t9)[1]) + 8) & 0xFFFFFFFF, $l1, $l2);
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
$l5 = ($l5 + 4294967272) & 0xFFFFFFFF;
$l7 = ($l7 + 24) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
