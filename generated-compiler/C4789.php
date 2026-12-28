<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4789 {
public static function f4789($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
C4759::f4759(($l0 + 8) & 0xFFFFFFFF, $l1, 19, $l3 & 2);
do {
do {
$t0 = $l0 + 44; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1) { break 1; }
$t2 = $l1 + 372; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l1 + 168; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = ((unpack('V', $__astroCompiler_M, $t2)[1]) !== (unpack('V', $__astroCompiler_M, $t3)[1]));
if ($t4) { break 2; }
C4769::f4769($l1);
break 2;
} while (false);
C4747::f4747(($l1 + 160) & 0xFFFFFFFF, 63);
} while (false);
C4747::f4747(($l1 + 160) & 0xFFFFFFFF, 46);
C4808::f4808(($l0 + 16) & 0xFFFFFFFF, $l1, $l1);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
