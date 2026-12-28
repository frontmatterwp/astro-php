<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5010 {
public static function f5010($l0, $l1, $l2) {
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
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
C4746::f4746($l1, unpack('V', $__astroCompiler_M, $t0)[1], unpack('V', $__astroCompiler_M, $t1)[1]);
$l4 = ($l1 + 160) & 0xFFFFFFFF;
do {
do {
do {
$t2 = C6191::f6191($l0);
$t3 = $t2;
if ($t3) { break 1; }
C4747::f4747($l4, 123);
C4748::f4748($l1);
$l5 = ($l0 + 8) & 0xFFFFFFFF;
C5931::f5931(($l3 + 8) & 0xFFFFFFFF, $l5);
do {
$t4 = $l3 + 12; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l6 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = ($l6 === 0);
if ($t5) { break 1; }
$t6 = $l3 + 8; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l7 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = ($l7 === 0);
if ($t7) { break 1; }
C5013::f5013($l7, $l1, $l2);
$l8 = ($l7 + 32) & 0xFFFFFFFF;
$l7 = ((($l6 << (5 & 31)) & 0xFFFFFFFF) + 4294967264) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t8 = ($l7 === 0);
if ($t8) { break 2; }
C4751::f4751($l1);
C4748::f4748($l1);
C5013::f5013($l8, $l1, $l2);
$l7 = ($l7 + 4294967264) & 0xFFFFFFFF;
$l8 = ($l8 + 32) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l0 + 24; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = ((unpack('V', $__astroCompiler_M, $t9)[1]) === 0);
if ($t10) { break 2; }
do {
$t11 = C2729::f2729($l5);
$t12 = $t11;
if ($t12) { break 1; }
C4751::f4751($l1);
C4748::f4748($l1);
} while (false);
$t13 = $l0 + 24; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
C5014::f5014(unpack('V', $__astroCompiler_M, $t13)[1], $l1, $l2);
break 2;
} while (false);
C5201::f5201($l4, 1141644, 2);
break 2;
} while (false);
C4748::f4748($l1);
C4747::f4747($l4, 125);
} while (false);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
