<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2545 {
public static function f2545($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l1 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = ($l2 !== $l3);
if ($t2) { break 1; }
$l4 = 0;
break 2;
} while (false);
$l5 = ($l2 + 4) & 0xFFFFFFFF;
$t3 = $l0 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l6 = unpack('V', $__astroCompiler_M, $t3)[1];
$l7 = ($l6 + 16) & 0xFFFFFFFF;
$l0 = (($l3 - $l2) & 0xFFFFFFFF) >> (3 & 31);
$t4 = $l6 + 12; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l2 = unpack('V', $__astroCompiler_M, $t4)[1];
$l4 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t5 = $l5; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = $l1 + 12; $t7 = unpack('V', $__astroCompiler_M, $t5)[1]; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
do {
$t8 = ($l2 === 0);
if ($t8) { break 1; }
$t9 = C736::f736($l7, ($l1 + 12) & 0xFFFFFFFF);
$t10 = C1260::f1260($l6, $t9, ($l1 + 12) & 0xFFFFFFFF);
$l3 = $t10;
$t11 = ($l3 === 0);
if ($t11) { break 1; }
$t12 = (($l3 + 4294967292) & 0xFFFFFFFF); if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l4 = ((unpack('V', $__astroCompiler_M, $t12)[1]) + $l4) & 0xFFFFFFFF;
} while (false);
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$l0 = ($l0 + 4294967295) & 0xFFFFFFFF;
$t13 = $l0;
if ($t13) { continue 1; }
break;
}
} while (false);
$__astroCompiler_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l4;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
