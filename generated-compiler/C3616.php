<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3616 {
public static function f3616($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
C3604::f3604($l0);
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('P', $__astroCompiler_M, $t0)[1];
$l3 = ($l2 & 0xFFFFFFFF);
do {
do {
do {
do {
do {
do {
$t1 = $l0 + 552; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ord($__astroCompiler_M[$t1]);
if ($t2) { break 1; }
$t3 = $l1;
if ($t3) { break 2; }
$t4 = (($l2 & 256) === 0);
if ($t4) { break 5; }
break 6;
} while (false);
$l4 = ((__shru64(($l2 & 256), 8)) & 0xFFFFFFFF);
$t5 = $l1;
if ($t5) { break 2; }
break 3;
} while (false);
$t6 = (($l3 & 255) === 43);
if ($t6) { break 4; }
$l4 = ((__shru64(($l2 & 256), 8)) & 0xFFFFFFFF);
} while (false);
$t7 = (($l3 & 255) !== 141);
if ($t7) { break 1; }
do {
$t8 = $l0 + 540; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = C7113::f7113(unpack('V', $__astroCompiler_M, $t8)[1]);
$t10 = ($t9 === 0);
if ($t10) { break 1; }
$l3 = 141;
break 2;
} while (false);
$s0 = $l4 ^ 1;
return $s0;
} while (false);
$t11 = $l4;
if ($t11) { break 2; }
} while (false);
$t12 = C4060::f4060($l3);
$s0 = $t12;
return $s0;
} while (false);
return 0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
