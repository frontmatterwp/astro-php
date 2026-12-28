<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1870 {
public static function f1870($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C5931::f5931(($l2 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$t0 = $l2 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = __mul32((unpack('V', $__astroCompiler_M, $t0)[1]), 48);
$t1 = $l2 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t2 = ($l3 === 0);
if ($t2) { break 1; }
C1834::f1834($l0, ($l4 + 8) & 0xFFFFFFFF);
C1946::f1946($l0, ($l4 + 24) & 0xFFFFFFFF);
do {
$t3 = $l4 + 32; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l5 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = ($l5 === 0);
if ($t4) { break 1; }
C1841::f1841($l0, ($l5 + 8) & 0xFFFFFFFF);
} while (false);
$t5 = $l4 + 36; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l5 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = ($l5 === 0);
if ($t6) { break 2; }
C1836::f1836($l0, $l5);
break 2;
} while (false);
do {
$t7 = $l1 + 24; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l4 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = ($l4 === 0);
if ($t8) { break 1; }
C1834::f1834($l0, ($l4 + 8) & 0xFFFFFFFF);
C1946::f1946($l0, ($l4 + 32) & 0xFFFFFFFF);
$t9 = $l4 + 44; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l4 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = ($l4 === 0);
if ($t10) { break 1; }
C1841::f1841($l0, ($l4 + 8) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
$l4 = ($l4 + 48) & 0xFFFFFFFF;
$l3 = ($l3 + 4294967248) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
