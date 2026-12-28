<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4941 {
public static function f4941($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 64);
if ($t1) { break 1; }
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C4833::f4833($l1, unpack('V', $__astroCompiler_M, $t2)[1]);
break 2;
} while (false);
C6306::f6306(($l3 + 8) & 0xFFFFFFFF, $l0);
do {
$t3 = $l3 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l4 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = C4826::f4826($l1, $l4);
$t5 = ($t4 === 0);
if ($t5) { break 1; }
C4833::f4833($l1, $l4);
C4745::f4745($l1);
} while (false);
C4845::f4845($l1, $l0);
} while (false);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
