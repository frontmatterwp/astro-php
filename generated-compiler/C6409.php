<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6409 {
public static function f6409($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = 0;
do {
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = ($l3 !== (unpack('V', $__astroCompiler_M, $t1)[1]));
if ($t2) { break 1; }
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$t3 = $l1; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l1 = ((unpack('V', $__astroCompiler_M, $t3)[1]) + 8) & 0xFFFFFFFF;
$t4 = $l0; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l0 = ((unpack('V', $__astroCompiler_M, $t4)[1]) + 4294967284) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l2 = (int)(($l3 === 0));
$t5 = ($l3 === 0);
if ($t5) { break 2; }
$l0 = ($l0 + 20) & 0xFFFFFFFF;
$t6 = C6287::f6287($l0, $l1);
$l4 = $t6;
$l1 = ($l1 + 20) & 0xFFFFFFFF;
$t7 = $l4;
if ($t7) { continue 1; }
break;
}
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
