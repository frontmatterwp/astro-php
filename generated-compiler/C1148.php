<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1148 {
public static function f1148($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t0 = (($l2 + (($l4 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$l6 = ($l4 + $l6) & 0xFFFFFFFF;
$t1 = ($l6 < $l4);
if ($t1) { break 2; }
$l4 = 1;
$l7 = $l5 & 1;
$l5 = 1;
$t2 = ($l7 === 0);
if ($t2) { continue 1; }
break;
}
$t3 = (__s32($l6) <= __s32(4294967295));
if ($t3) { break 2; }
$t4 = $l2 + 8; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
$t5 = $l3 + 24; $t6 = unpack('P', $__astroCompiler_M, $t4)[1]; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
__st64($__astroCompiler_M, $t5, $t6);
$t7 = $l2; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
$t8 = $l3 + 16; $t9 = unpack('P', $__astroCompiler_M, $t7)[1]; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
__st64($__astroCompiler_M, $t8, $t9);
C3391::f3391(($l3 + 8) & 0xFFFFFFFF, $l1, ($l3 + 16) & 0xFFFFFFFF, $l6);
$t10 = $l3 + 8; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
$t11 = $l0; $t12 = unpack('P', $__astroCompiler_M, $t10)[1]; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
__st64($__astroCompiler_M, $t11, $t12);
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
return;
} while (false);
C11809::f11809(1096144);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11769::f11769(1094436, 119, 1094496);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
