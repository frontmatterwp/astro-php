<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4979 {
public static function f4979($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
C4833::f4833($l1, unpack('V', $__astroCompiler_M, $t0)[1]);
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C4746::f4746($l1, unpack('V', $__astroCompiler_M, $t1)[1], unpack('V', $__astroCompiler_M, $t2)[1]);
C4745::f4745($l1);
$l3 = ($l1 + 160) & 0xFFFFFFFF;
C5201::f5201($l3, 1142006, 6);
do {
do {
$t3 = $l0 + 84; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ord($__astroCompiler_M[$t3]);
if ($t4) { break 1; }
C4748::f4748($l1);
break 2;
} while (false);
C5201::f5201($l3, 1142012, 6);
} while (false);
C4747::f4747($l3, 42);
$t5 = $l0 + 8; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$l4 = ord($__astroCompiler_M[$t5]);
C4748::f4748($l1);
do {
$t6 = ($l4 === 255);
if ($t6) { break 1; }
C5201::f5201($l3, 1142018, 3);
C5058::f5058(($l0 + 8) & 0xFFFFFFFF, $l1, $l2);
C4769::f4769($l1);
} while (false);
C5201::f5201($l3, 1142021, 4);
C4748::f4748($l1);
C4887::f4887($l1, ($l0 + 44) & 0xFFFFFFFF, 0);
do {
$t7 = $l0 + 76; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = ((unpack('V', $__astroCompiler_M, $t7)[1]) === 0);
if ($t8) { break 1; }
C4769::f4769($l1);
$t9 = $l0 + 76; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
C5059::f5059(unpack('V', $__astroCompiler_M, $t9)[1], $l1, $l2);
} while (false);
C4880::f4880($l1);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
