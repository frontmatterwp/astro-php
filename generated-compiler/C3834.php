<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3834 {
public static function f3834($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l1 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
C3823::f3823(($l1 + 8) & 0xFFFFFFFF, $l0);
do {
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l0 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 12; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l2 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = C716::f716($l0, $l2, 1114047, 1);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$l0 = 15;
break 2;
} while (false);
do {
$t4 = C716::f716($l0, $l2, 1114048, 5);
$t5 = ($t4 === 0);
if ($t5) { break 1; }
$l0 = 14;
break 2;
} while (false);
do {
$t6 = C716::f716($l0, $l2, 1114053, 6);
$t7 = ($t6 === 0);
if ($t7) { break 1; }
$l0 = 56;
break 2;
} while (false);
do {
$t8 = C716::f716($l0, $l2, 1114059, 6);
$t9 = ($t8 === 0);
if ($t9) { break 1; }
$l0 = 13;
break 2;
} while (false);
do {
$t10 = C716::f716($l0, $l2, 1114065, 7);
$t11 = ($t10 === 0);
if ($t11) { break 1; }
$l0 = 12;
break 2;
} while (false);
$t12 = C716::f716($l0, $l2, 1114072, 4);
$l0 = ($t12) ? 48 : 4;
} while (false);
$__astroCompiler_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
