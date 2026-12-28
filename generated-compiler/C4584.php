<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4584 {
public static function f4584($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l1 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
$t0 = $l0 + 288; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l6 = unpack('P', $__astroCompiler_M, $t0)[1];
C4585::f4585(($l1 + 8) & 0xFFFFFFFF, $l0);
$t1 = $l1 + 12; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l2 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l3 = ord($__astroCompiler_M[$t2]);
do {
do {
$t3 = $l0 + 296; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ((ord($__astroCompiler_M[$t3])) === 103);
if ($t4) { break 1; }
$l4 = 255;
$l5 = 0;
break 2;
} while (false);
C4022::f4022($l0, 103);
C4586::f4586($l1, $l0);
$t5 = $l1 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l5 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l1; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$l4 = ord($__astroCompiler_M[$t6]);
} while (false);
$t7 = $l0 + 544; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = $l0 + 548; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = C4533::f4533(unpack('V', $__astroCompiler_M, $t7)[1], ($l6 & 0xFFFFFFFF), unpack('V', $__astroCompiler_M, $t8)[1], $l3 & 1, $l2, $l4, $l5);
$l0 = $t9;
$__astroCompiler_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
