<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3843 {
public static function f3843($l0) {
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
$t2 = C716::f716($l0, $l2, 1113513, 1);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$l0 = 43;
break 2;
} while (false);
do {
$t4 = C716::f716($l0, $l2, 1114200, 5);
$t5 = ($t4 === 0);
if ($t5) { break 1; }
$l0 = 68;
break 2;
} while (false);
do {
$t6 = C716::f716($l0, $l2, 1114205, 2);
$t7 = ($t6 === 0);
if ($t7) { break 1; }
$l0 = 64;
break 2;
} while (false);
$t8 = C716::f716($l0, $l2, 1114207, 7);
$l0 = ($t8) ? 79 : 4;
} while (false);
$__astroCompiler_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
