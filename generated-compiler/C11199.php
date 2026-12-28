<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11199 {
public static function f11199($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$l4 = ($l3 + 4294967293) & 0xFFFFFFFF;
$l5 = (($l4 > $l3)) ? 0 : $l4;
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('V', $__astroCompiler_M, $t1)[1];
$l4 = ($l3 + 4294967293) & 0xFFFFFFFF;
$t2 = ($l5 !== ((($l4 > $l3)) ? 0 : $l4));
if ($t2) { break 1; }
do {
do {
do {
do {
$t3 = $l5;
if ($t3 === 0) { break 1; } elseif ($t3 === 1) { break 2; } elseif ($t3 === 2) { break 3; } elseif ($t3 === 3) { break 4; } else { break 1; }
} while (false);
$t4 = C11112::f11112($l0, $l1);
$s0 = $t4;
return $s0;
} while (false);
$t5 = $l0 + 4; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = $l1 + 4; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$s0 = (int)(((ord($__astroCompiler_M[$t5])) === (ord($__astroCompiler_M[$t6]))));
return $s0;
} while (false);
$t7 = $l0 + 4; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$t8 = $l1 + 4; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$s0 = (int)(((ord($__astroCompiler_M[$t7])) === (ord($__astroCompiler_M[$t8]))));
return $s0;
} while (false);
$t9 = $l0 + 4; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = $l1 + 4; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$t11 = ((ord($__astroCompiler_M[$t9])) !== (ord($__astroCompiler_M[$t10])));
if ($t11) { break 1; }
$t12 = $l0 + 5; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$t13 = $l1 + 5; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$l2 = (int)(((ord($__astroCompiler_M[$t12])) === (ord($__astroCompiler_M[$t13]))));
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
