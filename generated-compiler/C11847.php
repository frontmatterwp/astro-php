<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11847 {
public static function f11847($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0.0;
$l5 = 0.0;
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$l3 = $l2 & 2097152;
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('g', $__astroCompiler_M, $t1)[1];
do {
$t2 = $l2 & 268435456;
if ($t2) { break 1; }
do {
$l5 = abs($l4);
$t3 = ($l5 >= (10000000272564224.0));
if ($t3) { break 1; }
$t4 = ((int)(($l4 != (0.0)))) & ((int)(($l5 < (9.999999747378752E-5))));
if ($t4) { break 1; }
$t5 = C11763::f11763($l1, $l4, (int)(($l3 !== 0)), 1);
$s0 = $t5;
return $s0;
} while (false);
$t6 = C11764::f11764($l1, $l4, (int)(($l3 !== 0)), 0);
$s0 = $t6;
return $s0;
} while (false);
$t7 = $l1 + 14; if ($t7 < 0 || $t7 + 2 > $__astroCompiler_N) __oob($t7);
$t8 = C11759::f11759($l1, $l4, (int)(($l3 !== 0)), (ord($__astroCompiler_M[$t7]) | (ord($__astroCompiler_M[$t7 + 1]) << 8)));
return $t8;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
