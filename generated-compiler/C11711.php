<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11711 {
public static function f11711($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = $l0;
do {
do {
$t0 = (($l0 & 3) === 0);
if ($t0) { break 1; }
do {
$t1 = $l0; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ord($__astroCompiler_M[$t1]);
if ($t2) { break 1; }
$s0 = ($l0 - $l0) & 0xFFFFFFFF;
return $s0;
} while (false);
$l1 = ($l0 + 1) & 0xFFFFFFFF;
$t3 = (($l1 & 3) === 0);
if ($t3) { break 1; }
$t4 = $l1; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = ((ord($__astroCompiler_M[$t4])) === 0);
if ($t5) { break 2; }
$l1 = ($l0 + 2) & 0xFFFFFFFF;
$t6 = (($l1 & 3) === 0);
if ($t6) { break 1; }
$t7 = $l1; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$t8 = ((ord($__astroCompiler_M[$t7])) === 0);
if ($t8) { break 2; }
$l1 = ($l0 + 3) & 0xFFFFFFFF;
$t9 = (($l1 & 3) === 0);
if ($t9) { break 1; }
$t10 = $l1; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$t11 = ((ord($__astroCompiler_M[$t10])) === 0);
if ($t11) { break 2; }
$l1 = ($l0 + 4) & 0xFFFFFFFF;
$t12 = $l1 & 3;
if ($t12) { break 2; }
} while (false);
$l2 = ($l1 + 4294967292) & 0xFFFFFFFF;
$l1 = ($l1 + 4294967291) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l1 = ($l1 + 4) & 0xFFFFFFFF;
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$t13 = $l2; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l3 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = (((((16843008 - $l3) & 0xFFFFFFFF) | $l3) & 2155905152) === 2155905152);
if ($t14) { continue 1; }
break;
}
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t15 = $l2; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$l3 = ord($__astroCompiler_M[$t15]);
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t16 = $l3;
if ($t16) { continue 1; }
break;
}
} while (false);
return ($l1 - $l0) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
