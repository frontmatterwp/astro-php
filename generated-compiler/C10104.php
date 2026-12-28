<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10104 {
public static function f10104($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$l4 = ($l3 + 4294967246) & 0xFFFFFFFF;
$t1 = (($l4 > $l3)) ? 0 : $l4;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 4; } elseif ($t1 === 4) { break 5; } else { break 1; }
} while (false);
C7413::f7413($l0, $l1, $l2);
return;
} while (false);
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C9007::f9007($l0, unpack('g', $__astroCompiler_M, $t2)[1], 1207498, 2, $l2);
return;
} while (false);
C8874::f8874($l0, $l2, 1207131, 11);
return;
} while (false);
C8874::f8874($l0, $l2, 1207142, 11);
return;
} while (false);
C8874::f8874($l0, $l2, 1206194, 4);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
