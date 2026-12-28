<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3951 {
public static function f3951($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l4 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$t0 = C3702::f3702(1121490, 23);
$l5 = $t0;
C3657::f3657(($l4 + 8) & 0xFFFFFFFF, $l0, $l1, 1121513, 69);
$t1 = C3703::f3703($l5, ($l4 + 8) & 0xFFFFFFFF);
$t2 = C6882::f6882($t1, 1121582, 584);
$l1 = $t2;
do {
do {
$t3 = $l2; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = ((unpack('V', $__astroCompiler_M, $t3)[1]) !== 1);
if ($t4) { break 1; }
$t5 = $l2 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = $l2 + 8; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
C3659::f3659(($l4 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t5)[1], unpack('V', $__astroCompiler_M, $t6)[1], 1122166, 54);
$t7 = C3703::f3703($l1, ($l4 + 8) & 0xFFFFFFFF);
$l2 = $t7;
break 2;
} while (false);
$t8 = C6882::f6882($l1, 1122220, 158);
$l2 = $t8;
} while (false);
do {
$t9 = $l3; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = ((unpack('V', $__astroCompiler_M, $t9)[1]) !== 1);
if ($t10) { break 1; }
$t11 = $l3 + 4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = $l3 + 8; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
C3659::f3659(($l4 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t11)[1], unpack('V', $__astroCompiler_M, $t12)[1], 1122378, 41);
$t13 = C3703::f3703($l2, ($l4 + 8) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l4 + 32) & 0xFFFFFFFF;
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
