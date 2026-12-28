<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7172 {
public static function f7172($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
do {
do {
$l1 = ($l0 + 4294967287) & 0xFFFFFFFF;
$t0 = ($l1 > 23);
if ($t0) { break 1; }
$l2 = 1;
$t1 = (8388639 >> ($l1 & 31)) & 1;
if ($t1) { break 2; }
} while (false);
$l2 = 0;
$t2 = ($l0 < 133);
if ($t2) { break 1; }
do {
do {
$l1 = $l0 >> (8 & 31);
$t3 = ($l1 === 0);
if ($t3) { break 1; }
do {
$t4 = ($l1 === 48);
if ($t4) { break 1; }
$t5 = ($l1 === 32);
if ($t5) { break 3; }
$t6 = ($l1 !== 22);
if ($t6) { break 4; }
$l2 = (int)(($l0 === 5760));
break 4;
} while (false);
$l2 = (int)(($l0 === 12288));
break 3;
} while (false);
$t7 = ($l0 & 255) + 1253729; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$l2 = ord($__astroCompiler_M[$t7]);
break 2;
} while (false);
$t8 = ($l0 & 255) + 1253729; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$l2 = ((ord($__astroCompiler_M[$t8])) & 2) >> (1 & 31);
} while (false);
return $l2 & 1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
