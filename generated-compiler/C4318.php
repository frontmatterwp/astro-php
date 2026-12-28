<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4318 {
public static function f4318($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
C4249::f4249(($l4 + 4) & 0xFFFFFFFF, $l0);
$t0 = $l4 + 12; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l5 = ord($__astroCompiler_M[$t0]);
$t1 = $l4 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l6 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l4 + 4; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l7 = ord($__astroCompiler_M[$t2]);
$t3 = C4253::f4253($l0, 0, 0, 2);
$l8 = $t3;
do {
do {
do {
$t4 = $l2 & 255;
if ($t4 === 0) { break 3; } elseif ($t4 === 1) { break 1; } elseif ($t4 === 2) { break 2; } else { break 3; }
} while (false);
C4214::f4214($l0, $l8);
break 2;
} while (false);
C4216::f4216($l0, $l8);
} while (false);
C3735::f3735($l0, $l3, 0, 1);
$t5 = $l0 + 544; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = $l0 + 548; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = C4319::f4319(unpack('V', $__astroCompiler_M, $t5)[1], $l1, unpack('V', $__astroCompiler_M, $t6)[1], $l2, $l7, $l6, 19, $l8, 0, 0, $l5 & 1);
$l0 = $t7;
$__astroCompiler_G0 = ($l4 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
