<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C147 {
public static function f147($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
$t0 = $l0 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l1 === 0);
if ($t1) { break 1; }
$t2 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l2 = unpack('V', $__astroCompiler_M, $t2)[1];
$l0 = ($l2 + 8) & 0xFFFFFFFF;
$t3 = $l2; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$l6 = ((unpack('P', $__astroCompiler_M, $t3)[1]) ^ -1) & -9187201950435737472;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t4 = ($l1 === 0);
if ($t4) { break 2; }
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t5 = ($l6 !== 0);
if ($t5) { break 2; }
$l2 = ($l2 + 4294967008) & 0xFFFFFFFF;
$t6 = $l0; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
$l6 = ((unpack('P', $__astroCompiler_M, $t6)[1]) ^ -1) & -9187201950435737472;
$l0 = ($l0 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = __mul32(((((__ctz64($l6)) & 0xFFFFFFFF)) >> (3 & 31)), 4294967260);
$l4 = ($l2 + $l3) & 0xFFFFFFFF;
C20::f20(($l4 + 4294967260) & 0xFFFFFFFF);
$l5 = 4;
do {
$l4 = ($l4 + 4294967272) & 0xFFFFFFFF;
$t7 = $l4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = (__s32((unpack('V', $__astroCompiler_M, $t7)[1])) < __s32(2147483650));
if ($t8) { break 1; }
C20::f20($l4);
$l5 = 12;
} while (false);
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$l6 = (__add64($l6, -1)) & $l6;
C20::f20(((($l2 + (($l5 + $l3) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967272) & 0xFFFFFFFF);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
