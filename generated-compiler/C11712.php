<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11712 {
public static function f11712($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
do {
$t0 = $l2;
if ($t0) { break 1; }
$s0 = 0;
return $s0;
} while (false);
do {
do {
$t1 = $l0; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l3 = ord($__astroCompiler_M[$t1]);
$t2 = $l3;
if ($t2) { break 1; }
$l3 = 0;
break 2;
} while (false);
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t3 = $l1; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l4 = ord($__astroCompiler_M[$t3]);
$t4 = (($l3 & 255) !== $l4);
if ($t4) { break 2; }
$t5 = ($l4 === 0);
if ($t5) { break 2; }
$t6 = ($l2 === 0);
if ($t6) { break 2; }
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t7 = $l0; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$l3 = ord($__astroCompiler_M[$t7]);
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$t8 = $l3;
if ($t8) { continue 1; }
break;
}
$l3 = 0;
} while (false);
$l3 = $l3 & 255;
} while (false);
$t9 = $l1; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
return ($l3 - (ord($__astroCompiler_M[$t9]))) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
