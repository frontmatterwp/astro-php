<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6594 {
public static function f6594($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = 0;
do {
$t0 = C6287::f6287(($l0 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = $l0 + 20; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l3 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l1 + 20; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = ($l3 !== (unpack('V', $__astroCompiler_M, $t3)[1]));
if ($t4) { break 1; }
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$t5 = $l0 + 16; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l0 = ((unpack('V', $__astroCompiler_M, $t5)[1]) + 4294967260) & 0xFFFFFFFF;
$t6 = $l1 + 16; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l1 = unpack('V', $__astroCompiler_M, $t6)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l2 = (int)(($l3 === 0));
$t7 = ($l3 === 0);
if ($t7) { break 2; }
$l0 = ($l0 + 36) & 0xFFFFFFFF;
$t8 = C6595::f6595($l0, $l1);
$l4 = $t8;
$l1 = ($l1 + 36) & 0xFFFFFFFF;
$t9 = $l4;
if ($t9) { continue 1; }
break;
}
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
