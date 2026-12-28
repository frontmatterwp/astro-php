<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C568 {
public static function f568($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l5 = 0;
$l6 = 0;
do {
$t0 = (($l3 & 536870904) === 0);
if ($t0) { break 1; }
$l3 = $l3 >> (3 & 31);
$l5 = __mul32($l3, 48);
$l6 = __mul32($l3, 84);
$t1 = C568::f568($l0, ($l0 + $l5) & 0xFFFFFFFF, ($l0 + $l6) & 0xFFFFFFFF, $l3, $l4);
$l0 = $t1;
$t2 = C568::f568($l1, ($l1 + $l5) & 0xFFFFFFFF, ($l1 + $l6) & 0xFFFFFFFF, $l3, $l4);
$l1 = $t2;
$t3 = C568::f568($l2, ($l2 + $l5) & 0xFFFFFFFF, ($l2 + $l6) & 0xFFFFFFFF, $l3, $l4);
$l2 = $t3;
} while (false);
$t4 = $l0; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l3 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l1; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l4 = unpack('V', $__astroCompiler_M, $t5)[1];
$l5 = (int)(($l3 < $l4));
$t6 = $l2; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l6 = unpack('V', $__astroCompiler_M, $t6)[1];
return ($l5 ^ ((int)(($l3 < $l6)))) ? $l0 : (($l5 ^ ((int)(($l4 < $l6)))) ? $l2 : $l1);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
