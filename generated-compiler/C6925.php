<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6925 {
public static function f6925($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
do {
$t0 = ($l0 < 128);
if ($t0) { break 1; }
$t1 = ((($l0 > 261631)) ? 1078976 : ((($l0 >> (9 & 31)) + 1183912) & 0xFFFFFFFF)); if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = (((((ord($__astroCompiler_M[$t1])) << (5 & 31)) & 0xFFFFFFFF) + (($l0 >> (3 & 31)) & 63)) & 0xFFFFFFFF) + 1186560; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l0 = (ord($__astroCompiler_M[$t2])) >> (($l0 & 7) & 31);
break 2;
} while (false);
$t3 = $l0 + 1184448; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l0 = ord($__astroCompiler_M[$t3]);
} while (false);
return $l0 & 1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
