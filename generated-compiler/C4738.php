<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4738 {
public static function f4738($l0, $l1, $l2) {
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
$l4 = ($l0 + 8) & 0xFFFFFFFF;
C5931::f5931(($l3 + 8) & 0xFFFFFFFF, $l4);
do {
$t0 = $l3 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l5 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l5 === 0);
if ($t1) { break 1; }
$t2 = $l3 + 8; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l6 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = ($l6 === 0);
if ($t3) { break 1; }
C5067::f5067($l6, $l1, $l2);
$l7 = ($l6 + 48) & 0xFFFFFFFF;
$l6 = ((__mul32($l5, 48)) + 4294967248) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t4 = ($l6 === 0);
if ($t4) { break 2; }
C4751::f4751($l1);
C4748::f4748($l1);
C5067::f5067($l7, $l1, $l2);
$l6 = ($l6 + 4294967248) & 0xFFFFFFFF;
$l7 = ($l7 + 48) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t5 = $l0 + 24; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = ((unpack('V', $__astroCompiler_M, $t5)[1]) === 0);
if ($t6) { break 1; }
do {
$t7 = C2729::f2729($l4);
$t8 = $t7;
if ($t8) { break 1; }
C4751::f4751($l1);
C4748::f4748($l1);
} while (false);
$t9 = $l0 + 24; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
C5068::f5068(unpack('V', $__astroCompiler_M, $t9)[1], $l1, $l2);
} while (false);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
