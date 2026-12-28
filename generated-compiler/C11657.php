<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11657 {
public static function f11657($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
do {
$t0 = 0 + 1281696; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) === 1281696);
if ($t1) { break 1; }
$t2 = C11655::f11655(1281696);
} while (false);
$t3 = C11665::f11665(1281136);
C6::f6();
$l1 = ($l0 << (2 & 31)) & 0xFFFFFFFF;
$l2 = 1281696;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t4 = $l2 + 68; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = (((unpack('V', $__astroCompiler_M, $t4)[1]) + $l1) & 0xFFFFFFFF); $t6 = 0; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l2 + 8; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l2 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = ($l2 !== 1281696);
if ($t8) { continue 1; }
break;
}
C6::f6();
$t9 = (($l0 << (2 & 31)) & 0xFFFFFFFF) + 1281184; $t10 = 0; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = C11662::f11662(1281136);
return 0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
