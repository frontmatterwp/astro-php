<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2054 {
public static function f2054($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
C2055::f2055($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t0 = $l1 + 52; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
C2056::f2056($l0, ($l2 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t2 = $l1 + 56; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ((ord($__astroCompiler_M[$t2])) === 255);
if ($t3) { break 1; }
C2057::f2057($l0, ($l1 + 56) & 0xFFFFFFFF);
} while (false);
do {
$t4 = $l1 + 64; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l2 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = ($l2 === 0);
if ($t5) { break 1; }
C2058::f2058($l0, ($l2 + 8) & 0xFFFFFFFF);
} while (false);
$t6 = $l1 + 72; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l3 = __mul32((unpack('V', $__astroCompiler_M, $t6)[1]), 24);
$t7 = $l1 + 68; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l2 = unpack('V', $__astroCompiler_M, $t7)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t8 = ($l3 === 0);
if ($t8) { break 1; }
C2059::f2059($l0, ($l2 + 8) & 0xFFFFFFFF);
$t9 = $l2 + 16; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l4 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = ($l4 === 0);
if ($t10) { break 2; }
C2058::f2058($l0, ($l4 + 8) & 0xFFFFFFFF);
break 2;
} while (false);
$t11 = $l1 + 84; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
C2060::f2060($l0, unpack('V', $__astroCompiler_M, $t11)[1]);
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
