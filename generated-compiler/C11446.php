<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11446 {
public static function f11446($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C7513::f7513($l2, ($l2 + 12) & 0xFFFFFFFF, 20, $l0, $l1);
do {
do {
$t0 = $l2; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1;
if ($t1) { break 1; }
$l1 = 0;
break 2;
} while (false);
$t2 = $l2 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = C11422::f11422(1232056, $l1, unpack('V', $__astroCompiler_M, $t2)[1]);
$l1 = $t3;
} while (false);
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
