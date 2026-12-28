<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1508 {
public static function f1508($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l6 = 0;
$l6 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l6;
$t0 = C3350::f3350($l4, $l0, $l1, $l2, $l3);
$l1 = $t0;
do {
$t1 = $l4; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ((ord($__astroCompiler_M[$t1])) !== 1);
if ($t2) { break 1; }
C799::f799(($l6 + 8) & 0xFFFFFFFF, $l1, $l2, $l3, 1095300);
$t3 = $l6 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = $l6 + 12; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = C3345::f3345($l1, unpack('V', $__astroCompiler_M, $t3)[1], unpack('V', $__astroCompiler_M, $t4)[1]);
$t6 = ($t5 <= ($l1 ^ 4294967295));
if ($t6) { break 1; }
C11812::f11812(1095316, 42, 1095360);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l6 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
