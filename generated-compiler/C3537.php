<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3537 {
public static function f3537($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C3536::f3536($l0, $l1);
$t0 = $l0 + 544; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
C6769::f6769(($l2 + 12) & 0xFFFFFFFF, $l3);
do {
do {
$t1 = $l3 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l1 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l1 + 16; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l0 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = ($l0 < 36);
if ($t3) { break 1; }
$l0 = (($l0 + 4294967260) & 0xFFFFFFFF) & 4294967292;
$t4 = $l1; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = ($l0 < (unpack('V', $__astroCompiler_M, $t4)[1]));
if ($t5) { break 1; }
$t6 = $l1 + 16; $t7 = $l0; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
break 2;
} while (false);
$t8 = C7214::f7214($l3, 4, 36);
$l0 = $t8;
$t9 = $l0;
if ($t9) { break 1; }
C7216::f7216();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__copy($__astroCompiler_M, $l0, ($l2 + 12) & 0xFFFFFFFF, 36);
$__astroCompiler_G0 = ($l2 + 48) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
