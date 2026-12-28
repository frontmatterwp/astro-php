<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4895 {
public static function f4895($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
do {
do {
do {
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l3 + 1; if ($t2 < 0 || $t2 + 2 > $__astroCompiler_N) __oob($t2);
$l4 = (ord($__astroCompiler_M[$t2]) | (ord($__astroCompiler_M[$t2 + 1]) << 8));
$t3 = (($l4 & 255) !== 128);
if ($t3) { break 1; }
$l5 = 1141122;
$t4 = (($l4 >> (8 & 31)) + 4294967128) & 0xFFFFFFFF;
if ($t4 === 0) { break 3; } elseif ($t4 === 1) { break 2; } else { break 1; }
} while (false);
$t5 = $l1 + 4; $t6 = $l2; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l1; $t8 = ($l3 + 3) & 0xFFFFFFFF; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
return;
} while (false);
$l5 = 1141128;
} while (false);
C4840::f4840($l1, $l0, 3);
C5201::f5201(($l0 + 160) & 0xFFFFFFFF, $l5, 6);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
