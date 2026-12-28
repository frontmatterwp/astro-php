<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6693 {
public static function f6693($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = 0;
do {
$t0 = C6694::f6694(($l0 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = C6284::f6284(($l0 + 16) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$t4 = $l0 + 24; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l3 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l1 + 24; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = ($l3 !== (unpack('V', $__astroCompiler_M, $t5)[1]));
if ($t6) { break 1; }
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$t7 = $l0 + 20; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l0 = ((unpack('V', $__astroCompiler_M, $t7)[1]) + 4294967288) & 0xFFFFFFFF;
$t8 = $l1 + 20; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l1 = unpack('V', $__astroCompiler_M, $t8)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l2 = (int)(($l3 === 0));
$t9 = ($l3 === 0);
if ($t9) { break 2; }
$l0 = ($l0 + 8) & 0xFFFFFFFF;
$t10 = C6697::f6697($l0, $l1);
$l4 = $t10;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$t11 = $l4;
if ($t11) { continue 1; }
break;
}
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
