<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10336 {
public static function f10336($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l3 = ord($__astroCompiler_M[$t0]);
$l4 = ((($l3 < 3)) ? 3 : (($l3 + 4294967293) & 0xFFFFFFFF)) & 255;
$t1 = $l1; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l5 = ord($__astroCompiler_M[$t1]);
$t2 = ($l4 !== (((($l5 < 3)) ? 3 : (($l5 + 4294967293) & 0xFFFFFFFF)) & 255));
if ($t2) { break 1; }
$l2 = 1;
do {
do {
$t3 = ($l4 + 4294967294) & 0xFFFFFFFF;
if ($t3 === 0) { break 1; } elseif ($t3 === 1) { break 2; } else { break 3; }
} while (false);
$t4 = $l0 + 1; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = $l1 + 1; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$s0 = (int)(((ord($__astroCompiler_M[$t4])) === (ord($__astroCompiler_M[$t5]))));
return $s0;
} while (false);
$l2 = 0;
$t6 = ($l5 !== $l3);
if ($t6) { break 1; }
$t7 = $l0 + 1; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$t8 = $l1 + 1; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$l2 = (int)(((ord($__astroCompiler_M[$t7])) === (ord($__astroCompiler_M[$t8]))));
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
