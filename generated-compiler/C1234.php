<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1234 {
public static function f1234($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = (((((unpack('V', $__astroCompiler_M, $t0)[1]) - (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF); if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l1 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l2 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l2 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l1 = ($l1 - ((int)(($l1 >= (unpack('V', $__astroCompiler_M, $t3)[1]))))) & 0xFFFFFFFF;
$t4 = $l2 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l0 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = ($l1 < $l0);
if ($t5) { break 1; }
C11779::f11779($l1, $l0, 1096744);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t6 = $l2; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = (((unpack('V', $__astroCompiler_M, $t6)[1]) + (__mul32($l1, 24))) & 0xFFFFFFFF) + 20; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
return unpack('V', $__astroCompiler_M, $t7)[1];
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
