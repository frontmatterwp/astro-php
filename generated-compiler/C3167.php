<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3167 {
public static function f3167($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 48);
if ($t1) { break 1; }
$t2 = $l1 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C3162::f3162(($l3 + 8) & 0xFFFFFFFF, $l0, unpack('V', $__astroCompiler_M, $t2)[1], 1, $l2);
$t3 = $l3 + 12; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = $l1 + 12; $t5 = unpack('V', $__astroCompiler_M, $t3)[1]; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l1 + 8; $t7 = 15; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255);
C3164::f3164(($l1 + 20) & 0xFFFFFFFF, $l2);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
return;
} while (false);
C11753::f11753(1094512, 40, 1107656);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
