<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C153 {
public static function f153($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$t0 = $l0 + 16; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l2 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l0; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
$l4 = unpack('P', $__astroCompiler_M, $t2)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t3 = ($l4 === 0);
if ($t3) { break 1; }
$t4 = $l0; $t5 = (__add64($l4, -1)) & $l4; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
__st64($__astroCompiler_M, $t4, $t5);
$s0 = ($l1 - ((((((__ctz64($l4)) & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF) & 240)) & 0xFFFFFFFF;
return $s0;
} while (false);
$l1 = ($l1 + 4294967168) & 0xFFFFFFFF;
$t6 = $l0 + 16; $t7 = $l1; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$l3 = ($l2 + 8) & 0xFFFFFFFF;
$t8 = $l0 + 8; $t9 = $l3; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l2; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
$l4 = ((unpack('P', $__astroCompiler_M, $t10)[1]) ^ -1) & -9187201950435737472;
$t11 = $l0; $t12 = $l4; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
__st64($__astroCompiler_M, $t11, $t12);
$l2 = $l3;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
