<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1597 {
public static function f1597($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
C1714::f1714($l0, $l1, $l2);
C1554::f1554($l2, 123, $l1);
$t0 = $l1 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = __mul32((unpack('V', $__astroCompiler_M, $t0)[1]), 52);
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t2 = ($l3 === 0);
if ($t2) { break 2; }
C1564::f1564($l3, $l4, $l2);
$l3 = ($l3 + 4294967244) & 0xFFFFFFFF;
$l4 = ($l4 + 52) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t3 = $l2 + 340; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = (unpack('V', $__astroCompiler_M, $t3)[1]); $t5 = 124; if ($t4 < 0 || $t4 + 2 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255);
C1565::f1565($l0, ($l1 + 24) & 0xFFFFFFFF, $l2);
$t6 = $l2 + 340; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l2 + 340; $t8 = ((unpack('V', $__astroCompiler_M, $t6)[1]) + 4294967288) & 0xFFFFFFFF; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
C1715::f1715(($l0 + 852) & 0xFFFFFFFF, $l3, $l3);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
