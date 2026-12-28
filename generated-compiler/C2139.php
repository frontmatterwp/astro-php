<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2139 {
public static function f2139($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$t0 = $l1 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = __mul32((unpack('V', $__astroCompiler_M, $t0)[1]), 48);
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('V', $__astroCompiler_M, $t1)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t2 = ($l2 === 0);
if ($t2) { break 1; }
C2081::f2081($l0, ($l3 + 8) & 0xFFFFFFFF);
C2250::f2250($l0, ($l3 + 24) & 0xFFFFFFFF);
do {
$t3 = $l3 + 32; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l4 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = ($l4 === 0);
if ($t4) { break 1; }
C2138::f2138($l0, ($l4 + 8) & 0xFFFFFFFF);
} while (false);
$t5 = $l3 + 36; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l4 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = ($l4 === 0);
if ($t6) { break 2; }
C2083::f2083($l0, $l4);
break 2;
} while (false);
do {
$t7 = $l1 + 24; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l3 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = ($l3 === 0);
if ($t8) { break 1; }
C2081::f2081($l0, ($l3 + 8) & 0xFFFFFFFF);
C2250::f2250($l0, ($l3 + 32) & 0xFFFFFFFF);
$t9 = $l3 + 44; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l3 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = ($l3 === 0);
if ($t10) { break 1; }
C2138::f2138($l0, ($l3 + 8) & 0xFFFFFFFF);
} while (false);
return;
} while (false);
$l3 = ($l3 + 48) & 0xFFFFFFFF;
$l2 = ($l2 + 4294967248) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
