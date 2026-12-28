<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2622 {
public static function f2622($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroCompiler_G0 - 208) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C6631::f6631(($l2 + 8) & 0xFFFFFFFF, $l1);
__copy($__astroCompiler_M, ($l2 + 108) & 0xFFFFFFFF, $l0, 100);
__copy($__astroCompiler_M, $l0, ($l2 + 8) & 0xFFFFFFFF, 100);
do {
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l3 + 16; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l0 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = ($l0 < 100);
if ($t2) { break 1; }
$l0 = (($l0 + 4294967196) & 0xFFFFFFFF) & 4294967292;
$t3 = $l3; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = ($l0 < (unpack('V', $__astroCompiler_M, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l3 + 16; $t6 = $l0; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = C7214::f7214($l1, 4, 100);
$l0 = $t7;
$t8 = $l0;
if ($t8) { break 1; }
C7216::f7216();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__copy($__astroCompiler_M, $l0, ($l2 + 108) & 0xFFFFFFFF, 100);
$__astroCompiler_G0 = ($l2 + 208) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
