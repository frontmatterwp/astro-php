<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7075 {
public static function f7075($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
do {
$t0 = ($l0 < 128);
if ($t0) { break 1; }
$t1 = ((($l0 > 918015)) ? 1078976 : ((($l0 >> (9 & 31)) + 1184576) & 0xFFFFFFFF)); if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = (((((ord($__astroCompiler_M[$t1])) << (5 & 31)) & 0xFFFFFFFF) + (($l0 >> (3 & 31)) & 63)) & 0xFFFFFFFF) + 1186560; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l0 = ((int)((($l0 & 2097150) === 8204))) | ((ord($__astroCompiler_M[$t2])) >> (($l0 & 7) & 31));
break 2;
} while (false);
$t3 = $l0 + 1173440; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l0 = ((ord($__astroCompiler_M[$t3])) & 2) >> (1 & 31);
} while (false);
return $l0 & 1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
