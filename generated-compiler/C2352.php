<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2352 {
public static function f2352($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
C2089::f2089($l0, ($l1 + 64) & 0xFFFFFFFF);
do {
$t0 = $l1 + 36; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
C2090::f2090($l0, ($l2 + 8) & 0xFFFFFFFF);
} while (false);
$t2 = $l1 + 44; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l3 = __mul32((unpack('V', $__astroCompiler_M, $t2)[1]), 24);
$t3 = $l1 + 40; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l2 = unpack('V', $__astroCompiler_M, $t3)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t4 = ($l3 === 0);
if ($t4) { break 1; }
C2091::f2091($l0, ($l2 + 8) & 0xFFFFFFFF);
$t5 = $l2 + 16; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l4 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = ($l4 === 0);
if ($t6) { break 2; }
C2092::f2092($l0, ($l4 + 8) & 0xFFFFFFFF);
break 2;
} while (false);
$t7 = $l1 + 56; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
C2164::f2164($l0, ((unpack('V', $__astroCompiler_M, $t7)[1]) + 8) & 0xFFFFFFFF);
return;
} while (false);
$l2 = ($l2 + 24) & 0xFFFFFFFF;
$l3 = ($l3 + 4294967272) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
