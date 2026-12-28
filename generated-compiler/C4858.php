<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4858 {
public static function f4858($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l0 + 94; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = $l1 + 399; $t2 = (int)(((((ord($__astroCompiler_M[$t0])) << (16 & 31)) & 0xFFFFFFFF) !== 0)); if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255);
C4833::f4833($l1, 0);
do {
$t3 = $l0 + 40; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = ((unpack('V', $__astroCompiler_M, $t3)[1]) === 0);
if ($t4) { break 1; }
C4908::f4908(($l0 + 32) & 0xFFFFFFFF, $l1, $l3);
} while (false);
C5931::f5931(($l3 + 8) & 0xFFFFFFFF, ($l0 + 52) & 0xFFFFFFFF);
$t5 = $l3 + 12; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l4 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l3 + 8; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l5 = unpack('V', $__astroCompiler_M, $t6)[1];
C5931::f5931($l3, ($l0 + 68) & 0xFFFFFFFF);
$t7 = $l3; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = $l3 + 4; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
C4796::f4796($l1, $l5, $l4, unpack('V', $__astroCompiler_M, $t7)[1], unpack('V', $__astroCompiler_M, $t8)[1], $l2);
C4741::f4741($l1);
$t9 = $l0 + 4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
C4833::f4833($l1, unpack('V', $__astroCompiler_M, $t9)[1]);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
