<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4214 {
public static function f4214($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l1 + 44; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = C2729::f2729(((unpack('V', $__astroCompiler_M, $t0)[1]) + 8) & 0xFFFFFFFF);
$t2 = $t1;
if ($t2) { break 1; }
$t3 = $l1 + 44; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l1 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l1; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l1 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = C4215::f4215(unpack('V', $__astroCompiler_M, $t4)[1], unpack('V', $__astroCompiler_M, $t5)[1]);
C3573::f3573(($l0 + 320) & 0xFFFFFFFF, $t6);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
