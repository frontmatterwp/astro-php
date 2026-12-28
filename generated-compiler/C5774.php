<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5774 {
public static function f5774($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
$l3 = ($l0 + 56) & 0xFFFFFFFF;
$t0 = $l0 + 80; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l0 = unpack('V', $__astroCompiler_M, $t0)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = C5268::f5268(unpack('V', $__astroCompiler_M, $t1)[1], unpack('V', $__astroCompiler_M, $t2)[1], $l1);
$t4 = C5262::f5262($t3, $l2);
$l4 = $t4;
$t5 = ($l4 === 0);
if ($t5) { break 1; }
$t6 = $l4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$s0 = unpack('V', $__astroCompiler_M, $t6)[1];
return $s0;
} while (false);
$t7 = C5775::f5775($l3, $l1);
$t8 = $t7; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l1 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l1;
if ($t9) { continue 1; }
break;
}
return 0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
