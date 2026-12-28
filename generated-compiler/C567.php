<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C567 {
public static function f567($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
do {
$t0 = (($l3 & 536870904) === 0);
if ($t0) { break 1; }
$l3 = $l3 >> (3 & 31);
$l5 = __mul32($l3, 112);
$l6 = __mul32($l3, 196);
$t1 = C567::f567($l0, ($l0 + $l5) & 0xFFFFFFFF, ($l0 + $l6) & 0xFFFFFFFF, $l3, $l4);
$l0 = $t1;
$t2 = C567::f567($l1, ($l1 + $l5) & 0xFFFFFFFF, ($l1 + $l6) & 0xFFFFFFFF, $l3, $l4);
$l1 = $t2;
$t3 = C567::f567($l2, ($l2 + $l5) & 0xFFFFFFFF, ($l2 + $l6) & 0xFFFFFFFF, $l3, $l4);
$l2 = $t3;
} while (false);
do {
$t4 = $l0 + 16; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l5 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l1 + 16; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l6 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l0 + 12; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l3 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l1 + 12; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l4 = unpack('V', $__astroCompiler_M, $t7)[1];
$l7 = (($l3 === $l4)) ? ((int)(($l5 < $l6))) : ((int)(($l3 < $l4)));
$t8 = $l2 + 16; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l8 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l2 + 12; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = (int)(($l5 < $l8));
$l5 = unpack('V', $__astroCompiler_M, $t9)[1];
$t11 = ($l7 !== ((($l3 === $l5)) ? $t10 : ((int)(($l3 < $l5)))));
if ($t11) { break 1; }
$l0 = ($l7 ^ ((($l4 === $l5)) ? ((int)(($l6 < $l8))) : ((int)(($l4 < $l5))))) ? $l2 : $l1;
} while (false);
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
