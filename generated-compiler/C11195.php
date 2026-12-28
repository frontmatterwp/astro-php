<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11195 {
public static function f11195($l0, $l1) {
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
$t1 = $l3; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l0 = unpack('V', $__astroCompiler_M, $t1)[1];
$l4 = ($l0 + 4294967246) & 0xFFFFFFFF;
$l4 = (($l4 > $l0)) ? 0 : $l4;
$t2 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l5 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l5; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l1 = unpack('V', $__astroCompiler_M, $t3)[1];
$l0 = ($l1 + 4294967246) & 0xFFFFFFFF;
$t4 = ($l4 !== ((($l0 > $l1)) ? 0 : $l0));
if ($t4) { break 1; }
$l2 = 1;
do {
do {
$t5 = $l4;
if ($t5 === 0) { break 1; } elseif ($t5 === 1) { break 2; } else { break 3; }
} while (false);
$t6 = ($l1 > 50);
if ($t6) { break 2; }
$t7 = C10103::f10103($l3, $l5);
$s0 = $t7;
return $s0;
} while (false);
$t8 = $l3 + 4; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = $l5 + 4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l2 = (int)(((unpack('g', $__astroCompiler_M, $t8)[1]) == (unpack('g', $__astroCompiler_M, $t9)[1])));
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
