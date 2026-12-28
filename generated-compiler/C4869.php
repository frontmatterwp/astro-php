<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4869 {
public static function f4869($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l4 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
C6306::f6306(($l4 + 8) & 0xFFFFFFFF, $l1);
do {
$t1 = $l4 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = C4783::f4783($l0, unpack('V', $__astroCompiler_M, $t1)[1]);
$t3 = $t2;
if ($t3) { break 1; }
C4749::f4749($l0);
} while (false);
C4745::f4745($l0);
C4870::f4870($l1, $l0, $l0);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l2 = ((($l2 << (3 & 31)) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t4 = ($l2 === 0);
if ($t4) { break 2; }
C4751::f4751($l0);
C6306::f6306($l4, $l1);
do {
$t5 = $l4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = C4783::f4783($l0, unpack('V', $__astroCompiler_M, $t5)[1]);
$t7 = $t6;
if ($t7) { break 1; }
C4749::f4749($l0);
} while (false);
C4745::f4745($l0);
C4870::f4870($l1, $l0, $l0);
$l2 = ($l2 + 4294967288) & 0xFFFFFFFF;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l4 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
