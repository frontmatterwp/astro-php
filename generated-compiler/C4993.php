<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4993 {
public static function f4993($l0, $l1, $l2) {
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
C4747::f4747($l4, 123);
$l5 = ($l0 + 8) & 0xFFFFFFFF;
C5931::f5931(($l3 + 8) & 0xFFFFFFFF, $l5);
do {
$t2 = $l3 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l6 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = ($l6 === 0);
if ($t3) { break 1; }
$t4 = $l3 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l7 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = ($l7 === 0);
if ($t5) { break 1; }
C4996::f4996($l7, $l1, $l2);
$l8 = ($l7 + 8) & 0xFFFFFFFF;
$l7 = ((($l6 << (3 & 31)) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t6 = ($l7 === 0);
if ($t6) { break 2; }
C4751::f4751($l1);
C4748::f4748($l1);
C4996::f4996($l8, $l1, $l2);
$l7 = ($l7 + 4294967288) & 0xFFFFFFFF;
$l8 = ($l8 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t7 = $l0 + 24; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = ((unpack('V', $__astroCompiler_M, $t7)[1]) === 0);
if ($t8) { break 1; }
do {
$t9 = C2729::f2729($l5);
$t10 = $t9;
if ($t10) { break 1; }
C4751::f4751($l1);
C4748::f4748($l1);
} while (false);
$t11 = $l0 + 24; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
C4994::f4994(unpack('V', $__astroCompiler_M, $t11)[1], $l1, $l2);
} while (false);
C4747::f4747($l4, 125);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
